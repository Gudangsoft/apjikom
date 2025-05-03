<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Actions\Fortify\PasswordValidationRules;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    use PasswordValidationRules;

    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'password' => $this->passwordRules(),
        ]);

        /** @var App\Models\User $user */
        $user = Auth::user();

        $user->forceFill([
            'password' => Hash::make($data['password']),
        ])->save();

        return response()->noContent(204);
    }
}
