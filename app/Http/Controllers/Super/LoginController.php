<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Auth\AuthManagerController;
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

    public function store(LoginUserRequest $request,AuthManagerController $auth)
    {
        if($auth->super($request))
        {           
            $request->session()->regenerate();

            return redirect()->intended(route('super.dashboard'));
        }
        
        $error = ['message' => __('auth.failed')];

        $auth->logout($request);

        return back()->withErrors($error)->onlyInput('username');
    }
}
