<?php

namespace App\Models;

use Backpack\CRUD\app\Models\Traits\CrudTrait;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class CardRequest extends Model
{
    use CrudTrait;

    public const STATUSES = [
        'pending' => 'Pending',
        'approved' => 'Approved',
        'rejected' => 'Rejected',
    ];

    protected $fillable = ['person_id', 'note', 'status', 'rfid_card_id', 'processed_by', 'processed_at', 'fee_amount', 'fee_currency'];

    protected function casts(): array
    {
        return ['processed_at' => 'datetime', 'fee_amount' => 'decimal:2', 'payment_exempt' => 'boolean'];
    }

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function rfidCard()
    {
        return $this->belongsTo(RfidCard::class);
    }

    public function processor()
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    public function payment()
    {
        return $this->hasOne(CardPayment::class);
    }

    public function isPaymentSatisfied(): bool
    {
        return $this->payment_exempt || (
            $this->fee_amount !== null
            && $this->fee_currency !== null
            && $this->payment?->status === 'confirmed'
            && $this->payment->amount === $this->fee_amount
            && $this->payment->currency === $this->fee_currency
        );
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }
}
