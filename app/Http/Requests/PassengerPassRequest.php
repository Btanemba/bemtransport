<?php

namespace App\Http\Requests;

use App\Models\PassengerPass;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PassengerPassRequest extends FormRequest
{
    public function authorize(): bool
    {
        return backpack_user()?->hasAdministratorRole() ?? false;
    }

    public function rules(): array
    {
        return [
            'person_id' => ['required', 'integer', 'exists:persons,id'],
            'pass_type_id' => [
                'required',
                'integer',
                Rule::exists('pass_types', 'id')->where(fn ($query) => $query
                    ->where('is_active', true)
                    ->where('code', '!=', 'CARD')),
            ],
            'status' => [
                'sometimes',
                'required',
                Rule::in([
                    PassengerPass::STATUS_PENDING_PAYMENT,
                    PassengerPass::STATUS_PAYMENT_FAILED,
                    PassengerPass::STATUS_PAID,
                ]),
            ],
        ];
    }
}
