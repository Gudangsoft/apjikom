<?php

namespace App\Actions\Fortify;

use App\Http\Requests\AccountRegisterRequest;
use App\Models\Account;
use Illuminate\Support\Facades\Validator;
use Laravel\Fortify\Contracts\CreatesNewUsers;

class CreateNewUser implements CreatesNewUsers
{
    /**
     * Validate and create a newly registered user.
     *
     * @param  array<string, string>  $input
     */
    public function create(array $input): Account
    {

        Validator::make($input, [
            'email' => AccountRegisterRequest::baseRules()['email'],
            'password' => AccountRegisterRequest::baseRules()['password'],
            'captcha'=>['required','captcha']
        ])->validate();

        return (new Account())->createAccount($input['email'],$input['password']);

    }
}
