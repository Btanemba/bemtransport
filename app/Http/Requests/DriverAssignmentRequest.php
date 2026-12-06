<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class DriverAssignmentRequest extends FormRequest
{
    public function authorize()
    {
        return backpack_user()?->hasAdministratorRole() ?? false;
    }

    public function rules()
    {
        return [
            'person_id' => ['required', 'integer', Rule::exists('bem_role_person', 'person_id')->where(
                fn ($query) => $query->whereIn('bem_role_id', DB::table('bem_roles')->where('code', 'DRV')->select('id'))
            )],
            'vehicle_id' => ['required', 'integer', Rule::exists('vehicles', 'id')],
            'transport_route_id' => ['required', 'integer', Rule::exists('transport_routes', 'id')],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after:starts_at'],
        ];
    }
}
