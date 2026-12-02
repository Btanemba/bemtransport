<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use App\Models\RfidCard;
use Illuminate\Validation\Rule;

class RfidCardRequest extends FormRequest
{
    public function authorize(): bool
    {
        return backpack_user()?->hasAdministratorRole() ?? false;
    }

    protected function prepareForValidation(): void
    {
        foreach (['card_number', 'card_uid'] as $field) {
            if (is_string($this->input($field))) {
                $this->merge([$field => strtoupper(trim($this->input($field)))]);
            }
        }

        if ($this->input('status') === 'active') {
            $card = $this->route('id') ? RfidCard::find($this->route('id')) : null;
            $this->merge(['issued_at' => ($card?->issued_at ?? now())->toDateTimeString()]);
        }
    }

    public function rules(): array
    {
        $personRules = ['nullable', 'required_unless:status,unassigned', 'prohibited_if:status,unassigned', 'integer', 'exists:persons,id'];
        if ($this->input('status') === 'active') {
            $personRules[] = Rule::unique('rfid_cards', 'person_id')
                ->where(fn ($query) => $query->where('status', 'active'))
                ->ignore($this->route('id'));
        }

        return [
            'person_id' => $personRules,
            'card_number' => ['required', 'string', 'max:100', Rule::unique('rfid_cards', 'card_number')->ignore($this->route('id'))],
            'card_uid' => ['required', 'string', 'max:100', Rule::unique('rfid_cards', 'card_uid')->ignore($this->route('id'))],
            'issued_at' => ['nullable', 'required_unless:status,unassigned', 'prohibited_if:status,unassigned', 'date'],
            'status' => ['required', Rule::in(array_keys(RfidCard::STATUSES))],
        ];
    }
}
