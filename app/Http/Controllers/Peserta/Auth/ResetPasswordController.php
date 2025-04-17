<?php

namespace App\Http\Controllers\Peserta\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ResetPasswordController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        return view('peserta.auth.reset-password',compact('request'));
    }
}
