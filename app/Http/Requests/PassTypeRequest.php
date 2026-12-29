<?php

namespace App\Http\Requests;

use App\Models\PassType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PassTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        // only allow updates if the user is logged in
        return backpack_auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'code' => ['required', 'string', 'max:50', Rule::unique('pass_types', 'code')->ignore($this->route('id'))],
            'price' => ['required', 'numeric', 'decimal:0,2', 'min:0', 'max:99999999.99'],
            'currency' => ['required', 'string', 'size:3', 'regex:/^[A-Z]{3}$/'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'description' => ['nullable', 'string'],
            'is_active' => ['required', 'boolean'],
            'coverage' => [Rule::requiredIf($this->input('code') !== 'CARD'), 'nullable', Rule::in(array_keys(PassType::COVERAGE_OPTIONS))],
        ];
    }

    /**
     * Get the validation attributes that apply to the request.
     *
     * @return array
     */
    public function attributes()
    {
        return [
            //
        ];
    }

    /**
     * Get the validation messages that apply to the request.
     *
     * @return array
     */
    public function messages()
    {
        return [
            //
        ];
    }
}
