<?php

namespace App\Http\Controllers\Peserta\Auth;

use App\Http\Controllers\Auth\AuthManagerController;
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginPesertaRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function create()
    {
        if(Auth::guard('peserta')->check())
        {
            return redirect(route('peserta.dashboard'));
        }

        return view('peserta.auth.login');
    }

    public function store(LoginPesertaRequest $request,AuthManagerController $auth)
    {

        if($auth->peserta($request))
        {
            $request->session()->regenerate();

            return redirect(route('peserta.dashboard'));
        }

        $error = ['message' => __('auth.failed_login')];

        return back()->withErrors($error)
                    ->withInput(['email'=>$request->email]);
    }
}
