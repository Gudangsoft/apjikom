<?php

namespace App\Http\Controllers\Super\Auth;

use App\Http\Controllers\Auth\AuthManagerController;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        if(Auth::check())
        {
            return redirect(route('super.dashboard'));
        }

        return view('super.auth.login',['action'=>route('super.login.store')]);
    }

    public function store(LoginUserRequest $request,AuthManagerController $auth)
    {
        if(Auth::guard('account')->check())
        {
            return back()->withErrors(['message'=>__('auth.account_active')])->onlyInput('username');
        }

        if($super=$auth->super($request))
        {   
            $super->logLogin();      

            $request->session()->regenerate();

            return redirect(route('super.dashboard'));
        }
        
        $error = ['message' => __('auth.failed')];

        $auth->logout($request);

        return back()->withErrors($error)->onlyInput('username');
    }
}
