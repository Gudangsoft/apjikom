<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManageProfileController extends AccountRoot
{
    public function create()
    {
        return view('account.profiles')->with('menu',$this->menu());
    }
}
