<?php

namespace App\Http\Controllers\Admin\Auth;

use App\Facades\Action;
use App\Http\Controllers\Auth\AuthManagerController;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginUserRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        if(Auth::check())
        {
            return redirect(route('admin.dashboard'));
        }

        return view('admin.auth.login',['action'=>route('admin.login.store')]);
    }

    public function store(LoginUserRequest $request,AuthManagerController $auth)
    {
        if(Auth::guard('account')->check())
        {
            return back()->withErrors(['message'=>__('auth.account_active')])->onlyInput('username');
        }

        if ($admin = $auth->admin($request)) 
        {
            $admin->logLogin();

            $request->session()->regenerate();

            return redirect(route('admin.dashboard'));
        }

        $error = ['message' => __('auth.failed')];

        return back()->withErrors($error)->onlyInput('username');

    }
}
