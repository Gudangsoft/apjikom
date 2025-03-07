<?php

namespace App\Http\Controllers\Super;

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
            return redirect(route('super.dashboard'));
        }

        return view('super.login.index');
    }

    public function store(LoginUserRequest $request)
    {
        if (Auth::attempt($request->validated())) {

            $request->session()->regenerate();

            return redirect()->intended(route('super.dashboard'));
        }

        return back()->withErrors(

            ['alert' => __('auth.failed')]

        )->onlyInput('username');
    }
}
