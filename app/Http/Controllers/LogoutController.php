<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\AuthManagerController;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    public function store(Request $request,AuthManagerController $auth)
    {
        $auth->logout($request);

        return redirect()->back();

    }
}
