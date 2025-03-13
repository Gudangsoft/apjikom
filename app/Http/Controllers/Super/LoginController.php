<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginUserRequest;
use App\Models\Role;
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

        return view('super.login.index',['action'=>route('super.login.store')]);
    }

    public function store(LoginUserRequest $request)
    {
        if (Auth::attempt($request->validated())) {

            abort_if(!$request->user()->hasRole('superuser'),403);
            
            $request->session()->regenerate();

            return redirect()->intended(route('super.dashboard'));
        }

        return back()->withErrors(

            ['alert' => __('auth.failed')]

        )->onlyInput('username');
    }
}
