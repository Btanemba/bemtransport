<?php

namespace App\Http\Requests;

use App\Models\BemRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BemRoleRequest extends FormRequest
{
    public function authorize()
    {
        $user = backpack_user();
        if (! $user) {
            return false;
        }

        if ($user->hasAdministratorRole()) {
            return true;
        }

        return strtoupper(trim((string) $this->input('code'))) !== 'ADM'
            && ! BemRole::whereKey($this->route('id'))->where('code', 'ADM')->exists();
    }

    public function rules()
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('bem_roles', 'name')->ignore($this->route('id'))],
            'description' => ['nullable', 'string'],
        ];
    }
}
