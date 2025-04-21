<?php

namespace App\Actions\Fortify;

use App\Models\Account;
use App\Rules\FullName;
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
    public function create(array $input): Account
    {

        Validator::make($input, [
            'name' => ['required','min:3','max:100',new FullName],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique(Account::class),
            ],
            'password' => $this->passwordRules(),
            'captcha'=>['required','captcha']
        ])->validate();

        return (new Account())->createAccount($input['name'],$input['email'],$input['password']);

    }
}
