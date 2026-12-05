<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StopRequest extends FormRequest
{
    public function authorize()
    {
        return backpack_user()?->hasAdministratorRole() ?? false;
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
        ];
    }
}
