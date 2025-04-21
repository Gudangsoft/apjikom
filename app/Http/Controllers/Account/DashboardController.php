<?php

namespace App\Http\Controllers\Account;

use Illuminate\Http\Request;

class DashboardController extends AccountRoot
{
    public function create()
    {
            return view('account.dashboard')->with('menu',$this->menu());
    }
}
