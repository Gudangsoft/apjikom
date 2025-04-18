<?php

namespace App\Http\Controllers\Super;

use Illuminate\Http\Request;

class ManageProfileController extends SuperRoot
{
    public function create()
    {
        return view('super.profiles')->with('menu',$this->menu());
    }
}
