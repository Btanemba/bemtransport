<?php

namespace App\Http\Requests;

use App\Models\BemRole;
use App\Models\Person;
use Backpack\CRUD\app\Library\Validation\Rules\ValidUpload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PersonRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        $user = backpack_user();
        if (! $user) {
            return false;
        }

        if ($user->hasAdministratorRole()) {
            return true;
        }

        $assigningAdmin = BemRole::whereKey($this->input('bem_role_id'))->where('code', 'ADM')->exists();
        $editingAdmin = $this->route('id') && Person::whereKey($this->route('id'))
            ->whereHas('bemRoles', fn ($query) => $query->where('code', 'ADM'))->exists();

        return ! $assigningAdmin && ! $editingAdmin;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        $rules = ['bem_role_id' => 'required|integer|exists:bem_roles,id'];
        $rules['identification_type'] = 'required|in:national_id,passport_number';
        $rules['passport_number'] = 'nullable|required_if:identification_type,passport_number|string|max:255|unique:persons,passport_number,' . $this->route('id');
        $rules['national_id'] = 'nullable|required_if:identification_type,national_id|string|max:255|unique:persons,national_id,' . $this->route('id');
        $rules['id_document'] = ValidUpload::field('nullable')->file('file|mimes:pdf,jpg,jpeg,png,gif,webp|max:10240');
        $rules['profile_photo'] = ValidUpload::field('required')->file('image|mimes:jpg,jpeg,png,gif,webp|max:5120');
        $rules['first_name'] = 'required|string|max:255';
        $rules['last_name'] = 'required|string|max:255';
        $rules['phone'] = ['required', 'string', 'max:255', Rule::unique('persons', 'phone')->ignore($this->route('id'))];
        $rules['date_of_birth'] = 'required|date';
        $rules['gender'] = 'required|string|in:male,female,other';
        $rules['address'] = 'required|string|max:255';
        $rules['city'] = 'required|string|max:255';
        $rules['number'] = 'required|string|max:255';
        $rules['county'] = 'required|string|max:255';


        if ($this->isMethod('post')) {
            $rules['email'] = 'required|email|max:255|unique:users,email,' . $this->route('id');
        }

        return $rules;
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
