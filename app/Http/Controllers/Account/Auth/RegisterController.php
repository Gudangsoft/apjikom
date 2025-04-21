<?php

namespace App\Http\Controllers\Account\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function create()
    {
        if(Auth::guard('account')->check())
        {
            return redirect(route('account.dashboard'));
        }

        return view('account.auth.register');
    }

}
