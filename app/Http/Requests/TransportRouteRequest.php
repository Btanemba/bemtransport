<?php

namespace App\Http\Requests;

use App\Models\Stop;
use App\Models\PassType;
use App\Models\TransportRoute;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TransportRouteRequest extends FormRequest
{
    public function authorize()
    {
        return backpack_user()?->hasAdministratorRole() ?? false;
    }

    public function rules()
    {
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['nullable', 'string', 'max:50', Rule::unique('transport_routes', 'code')->ignore($this->route('id'))],
            'status' => ['required', Rule::in(array_keys(TransportRoute::STATUSES))],
            'coverage' => ['required', Rule::in(array_keys(PassType::COVERAGE_OPTIONS))],
            'stop_ids' => ['required', 'array', 'list', 'min:2'],
            'stop_ids.*' => ['required', function ($attribute, $value, $fail) {
                if ($value !== 'new' && (! is_scalar($value) || ! ctype_digit((string) $value) || ! Stop::whereKey($value)->exists())) {
                    $fail('Please select a valid stop.');
                } elseif ($value !== 'new' && collect($this->input('stop_ids', []))->filter(
                    fn ($stopId) => is_scalar($stopId) && ctype_digit((string) $stopId) && (int) $stopId === (int) $value
                )->count() > 1) {
                    $fail('Each stop can only be selected once.');
                }
            }],
            'stop_names' => ['nullable', 'array'],
            'stop_names.*' => ['nullable', 'string', 'max:255'],
            'travel_minutes' => ['nullable', 'array'],
            'travel_minutes.*' => ['nullable', 'integer', 'min:0', 'max:1440'],
            'schedule' => ['sometimes', 'required', 'array:mon_sat,sunday'],
        ];

        foreach (['mon_sat', 'sunday'] as $dayGroup) {
            $rules['schedule.' . $dayGroup] = ['required_with:schedule', 'array:status,times'];
            $rules['schedule.' . $dayGroup . '.status'] = ['required_with:schedule', Rule::in(['not_set', 'no_service', 'departures'])];
            $rules['schedule.' . $dayGroup . '.times'] = ['exclude_unless:schedule.' . $dayGroup . '.status,departures', 'required', 'array', 'list', 'min:1'];
            $rules['schedule.' . $dayGroup . '.times.*'] = ['exclude_unless:schedule.' . $dayGroup . '.status,departures', 'required', 'date_format:H:i', 'distinct'];
        }

        foreach ((array) $this->input('stop_ids', []) as $index => $stopId) {
            if ($stopId === 'new') {
                $rules['stop_names.' . $index] = ['required', 'string', 'max:255'];
            }
        }

        return $rules;
    }
}
