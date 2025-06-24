<?php

namespace App\Http\Controllers\Account\Auth;

use App\Http\Controllers\Auth\AuthManagerController;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginAccountRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        if(Auth::guard('account')->check())
        {
            return redirect(route('account.dashboard'));
        }

        return view('account.auth.login');
    }

    public function store(LoginAccountRequest $request,AuthManagerController $auth)
    {
        if(Auth::guard('web')->check())
        {
            return  back()->withErrors(['message'=>__('auth.user_active')]);
        }

        if($account = $auth->account($request))
        {
            $account->logLogin();

            $request->session()->regenerate();

            return redirect(route('account.dashboard'));
        }

        $error = ['message' => __('auth.failed_login')];

        return back()->withErrors($error)
                    ->withInput(['email'=>$request->email]);
    }
}
