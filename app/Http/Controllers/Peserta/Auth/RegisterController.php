<?php

namespace App\Http\Controllers\Peserta\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function create()
    {
        if(Auth::guard('peserta')->check())
        {
            return redirect(route('peserta.dashboard'));
        }

        return view('peserta.auth.register');
    }

}
