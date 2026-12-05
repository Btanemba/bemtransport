<?php

namespace App\Http\Requests;

use App\Models\Vehicle;
use Backpack\CRUD\app\Library\Validation\Rules\ValidUploadMultiple;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VehicleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return backpack_auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $id = $this->route('id');

        return [
            'vehicle_number' => ['required', 'string', 'max:50', Rule::unique('vehicles', 'vehicle_number')->ignore($id)],
            'registration_plate' => ['required', 'string', 'max:50', Rule::unique('vehicles', 'registration_plate')->ignore($id)],
            'vin' => ['nullable', 'string', 'max:100', Rule::unique('vehicles', 'vin')->ignore($id)],
            'make' => ['required', 'string', 'max:100'],
            'model' => ['required', 'string', 'max:100'],
            'year' => ['nullable', 'integer', 'min:1950', 'max:' . (now()->year + 1)],
            'type' => ['required', Rule::in(array_keys(Vehicle::TYPES))],
            'photos' => ValidUploadMultiple::field('nullable')->file('image|mimes:jpg,jpeg,png,gif,webp|max:5120'),
            'seating_capacity' => ['required', 'integer', 'min:1', 'max:65535'],
            'standing_capacity' => ['nullable', 'integer', 'min:0', 'max:65535'],
            'status' => ['required', Rule::in(array_keys(Vehicle::STATUSES))],
            'insurance_expires_at' => ['nullable', 'date'],
            'inspection_due_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ];
    }
}
