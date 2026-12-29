<?php

namespace App\Services;

use App\Models\PassengerPass;
use App\Models\PassType;
use App\Models\Person;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PassengerPassService
{
    private const EDITABLE_STATUSES = [
        PassengerPass::STATUS_PENDING_PAYMENT,
        PassengerPass::STATUS_PAYMENT_FAILED,
    ];

    public function validatePassenger(int $personId): Person
    {
        $person = Person::whereKey($personId)
            ->lockForUpdate()
            ->firstOrFail();

        abort_unless(
            $person->isPassenger() && $person->isApproved(),
            422,
            'Select an approved passenger.'
        );

        $this->assertHasActiveCard($person);

        return $person;
    }

    public function availablePassType(int $id): PassType
    {
        return PassType::query()
            ->where('is_active', true)
            ->where('code', '!=', 'CARD')
            ->lockForUpdate()
            ->findOrFail($id);
    }

    public function pendingPurchaseAttributes(
        PassType $passType
    ): array {
        $duration = $passType->duration_hours * 60;

        if ($duration <= 0 || $duration != (int) $duration) {
            throw new RuntimeException('Invalid pass duration.');
        }

        return [
            'status' => PassengerPass::STATUS_PENDING_PAYMENT,
            'amount' => $passType->price,
            'currency' => $passType->currency,
            'duration_minutes' => (int) $duration,
            'coverage' => $passType->coverage,
            'paid_at' => null,
            'starts_at' => null,
            'expires_at' => null,
        ];
    }

    public function createPass(
        int $personId,
        int $passTypeId
    ): PassengerPass {
        return DB::transaction(function () use (
            $personId,
            $passTypeId
        ) {
            $person = $this->validatePassenger($personId);
            $passType = $this->availablePassType($passTypeId);

            return PassengerPass::create([
                'person_id' => $person->id,
                'pass_type_id' => $passType->id,
                ...$this->pendingPurchaseAttributes($passType),
            ]);
        }, 3);
    }

    public function updatePendingPass(
        int $passId,
        int $personId,
        int $passTypeId,
        string $status
    ): PassengerPass {
        abort_unless(
            in_array($status, [
                PassengerPass::STATUS_PENDING_PAYMENT,
                PassengerPass::STATUS_PAYMENT_FAILED,
                PassengerPass::STATUS_PAID,
            ], true),
            422,
            'Invalid passenger pass status.'
        );

        $original = PassengerPass::findOrFail($passId);
        $originalPersonId = (int) $original->person_id;

        return DB::transaction(function () use (
            $passId,
            $personId,
            $passTypeId,
            $status,
            $originalPersonId
        ) {
            $this->lockPassengers([$originalPersonId, $personId]);

            $pass = PassengerPass::whereKey($passId)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $pass->person_id !== $originalPersonId) {
                throw new RuntimeException('Pass ownership changed; reload and try again.');
            }

            abort_unless(
                in_array($pass->status, self::EDITABLE_STATUSES, true),
                409,
                'Only pending or failed passes can be edited.'
            );

            $person = Person::findOrFail($personId);
            abort_unless(
                $person->isPassenger() && $person->isApproved(),
                422,
                'Select an approved passenger.'
            );
            $this->assertHasActiveCard($person);

            $passType = $this->availablePassType($passTypeId);
            $attributes = $this->pendingPurchaseAttributes($passType);
            if ((int) $pass->pass_type_id === $passTypeId) {
                unset($attributes['coverage']);
            }
            if ($status === PassengerPass::STATUS_PAYMENT_FAILED) {
                $attributes['status'] = PassengerPass::STATUS_PAYMENT_FAILED;
            }

            $pass->update([
                'person_id' => $person->id,
                'pass_type_id' => $passType->id,
                ...$attributes,
            ]);

            if ($status === PassengerPass::STATUS_PAID) {
                return $this->activateLockedPass($pass);
            }

            return $pass;
        }, 3);
    }

    public function deletePendingPass(int $passId): void
    {
        $original = PassengerPass::findOrFail($passId);
        $originalPersonId = (int) $original->person_id;

        DB::transaction(function () use ($passId, $originalPersonId) {
            $this->lockPassengers([$originalPersonId]);

            $pass = PassengerPass::whereKey($passId)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $pass->person_id !== $originalPersonId) {
                throw new RuntimeException('Pass ownership changed; reload and try again.');
            }

            abort_unless(
                in_array($pass->status, self::EDITABLE_STATUSES, true),
                409,
                'Only pending or failed passes can be deleted.'
            );

            $pass->delete();
        }, 3);
    }

    public function activatePass(int $passId): PassengerPass
    {
        return DB::transaction(function () use ($passId) {

            $personId = PassengerPass::findOrFail($passId)->person_id;

            Person::whereKey($personId)
                ->lockForUpdate()
                ->firstOrFail();

            $pass = PassengerPass::whereKey($passId)
                ->lockForUpdate()
                ->firstOrFail();

            if ((int) $pass->person_id !== (int) $personId) {
                throw new RuntimeException('Passenger has changed.');
            }

            return $this->activateLockedPass($pass);
        }, 3);
    }

    public function getActivePass(
        int $personId
    ): ?PassengerPass {
        $now = now();

        return PassengerPass::query()
            ->where('person_id', $personId)
            ->where('status', PassengerPass::STATUS_PAID)
            ->whereNotNull('paid_at')
            ->where('starts_at', '<=', $now)
            ->where('expires_at', '>', $now)
            ->first();
    }

    public function hasValidPass(int $personId): bool
    {
        return $this->getActivePass($personId) !== null;
    }

    private function assertHasActiveCard(Person $person): void
    {
        abort_unless(
            $person->rfidCards()->where('status', 'active')->exists(),
            422,
            'This passenger does not have an active bus card. Allocate a bus card before selling a pass.'
        );
    }

    private function lockPassengers(array $personIds): void
    {
        $personIds = array_values(array_unique(array_map('intval', $personIds)));
        sort($personIds, SORT_NUMERIC);

        foreach ($personIds as $personId) {
            Person::whereKey($personId)->lockForUpdate()->firstOrFail();
        }
    }

    private function activateLockedPass(PassengerPass $pass): PassengerPass
    {
        if ($pass->status === PassengerPass::STATUS_PAID) {
            return $pass;
        }

        if ($pass->status !== PassengerPass::STATUS_PENDING_PAYMENT) {
            throw new RuntimeException('This pass cannot be activated.');
        }

        if ($pass->duration_minutes <= 0) {
            throw new RuntimeException('Invalid pass duration.');
        }

        $now = now();

        $latestPass = PassengerPass::query()
            ->where('person_id', $pass->person_id)
            ->where('status', PassengerPass::STATUS_PAID)
            ->where('expires_at', '>', $now)
            ->orderByDesc('expires_at')
            ->lockForUpdate()
            ->first();

        $startsAt = $latestPass
            ? $latestPass->expires_at->copy()
            : $now->copy();

        $pass->update([
            'status' => PassengerPass::STATUS_PAID,
            'paid_at' => $now,
            'starts_at' => $startsAt,
            'expires_at' => $startsAt->copy()
                ->addMinutes($pass->duration_minutes),
        ]);

        return $pass;
    }
}
