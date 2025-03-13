<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginUserRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index()
    {
        if(Auth::check())
        {
            return redirect(route('admin.dashboard'));
        }

        return view('admin.login.index',['action'=>route('admin.login.store')]);
    }

    public function store(LoginUserRequest $request)
    {
        if (Auth::attempt($request->validated())) {

            $request->session()->regenerate();

            return redirect()->intended(route('admin.dashboard'));
        }

        return back()->withErrors(

            ['alert' => __('auth.failed')]

        )->onlyInput('username');
    }
}
