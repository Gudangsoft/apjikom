<?php

namespace App\Http\Controllers\Account\Auth;

use App\Http\Controllers\Auth\AuthManagerController;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class ResetPasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request,AuthManagerController $auth)
    {
        if(auth('account')->check() && 
            $this->checkHasPasswordResetToken(auth('account')->user()->email,$request->token)
        )
        {
            $auth->logout($request);

            return view('account.auth.reset-password',compact('request'));
        }
        
        if(auth('account')->check())
        {
            return redirect(route('account.dashboard'));
        }

        return view('account.auth.reset-password',compact('request'));
        
    }

    protected function checkHasPasswordResetToken($email,$token)
    {
        $found = DB::table('password_reset_tokens')
            ->where('email',$email)
            ->first();

        return $found ? Hash::check($token,$found?->token) :false;

    }
}
