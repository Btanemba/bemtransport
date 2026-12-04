<?php

namespace App\Http\Controllers\Auth;

use App\Models\BemRole;
use App\Models\Person;
use Backpack\CRUD\app\Http\Controllers\Auth\RegisterController as BackpackRegisterController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class RegisterController extends BackpackRegisterController
{
    /**
     * Registration only asks for email + password. The rest of the
     * profile is completed by the user on the My Profile page.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'email' => 'required|email|max:255|unique:users',
            'password' => 'required|min:6|confirmed',
        ]);
    }

    /**
     * Create a Person with the default PSG (Passenger) role
     * and a User account linked to it.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Auth\Authenticatable
     */
    protected function create(array $data)
    {
        return DB::transaction(function () use ($data) {
            // Placeholder name until the user completes their profile.
            $placeholder = Str::of($data['email'])->before('@')->toString();

            $person = Person::create([
                'first_name' => $placeholder,
                'last_name' => '',
            ]);

            // Self-registered accounts must be reviewed by an administrator
            // before they can use the dashboard (see EnsureAccountApproved).
            $person->forceFill(['account_status' => Person::STATUS_PENDING])->save();

            $psgRole = BemRole::firstOrCreate(
                ['code' => 'PSG'],
                ['name' => 'Passenger', 'description' => 'Default role for self-registered users'],
            );
            $person->bemRoles()->attach($psgRole->id);

            return $person->user()->create([
                'name' => $placeholder,
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
            ]);
        });
    }
}
