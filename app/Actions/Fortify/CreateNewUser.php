<?php

namespace App\Actions\Fortify;

use App\Models\Peserta;
use App\Models\Role;
use App\Rules\FullName;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    use PasswordValidationRules;

    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): Peserta
    {

        Validator::make($input, [
            'name' => ['required','min:3','max:100',new FullName],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(Peserta::class),
            ],
            'password' => $this->passwordRules(),
            'captcha'=>['required','captcha']
        ])->validate();

        return Peserta::create([
            'name' => $input['name'],
            'email' => $input['email'],
            'role_id'=>(new Role())->roleId('peserta'),
            'password' => Hash::make($input['password']),
        ]);
    }
}
