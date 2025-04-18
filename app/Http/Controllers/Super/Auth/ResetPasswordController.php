<?php

namespace App\Http\Controllers\Super\Auth;

use App\Actions\Fortify\PasswordValidationRules;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    use PasswordValidationRules;


    public function __invoke(Request $request)
    {

        $data = $request->validate([
            'password' => $this->passwordRules(),
        ]);

        auth()?->user()->forceFill([
            'password' => Hash::make($data['password']),
        ])->save();

        return response()->noContent(204);
    }
}
