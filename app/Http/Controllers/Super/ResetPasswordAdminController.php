<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ResetPasswordAdminController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $data = $request->validate([
            'user'     => ['required', 'exists:users,id'],
            'password' => ['required', 'min:5'],
        ]);

        $user = User::find($data['user']);

        $updated = $user->update([
            'password' => Hash::make($data['password']),
        ]);

        $user->logoutAllSession();

        $user->setRememberToken(null);

        $user->save();

        return response()->noContent($updated ? 204 : 200);
    }
}
