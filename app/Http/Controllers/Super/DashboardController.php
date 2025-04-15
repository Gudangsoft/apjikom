<?php

namespace App\Http\Controllers\Super;

use Illuminate\Http\Request;

class DashboardController extends SuperRoot
{
    public function create()
    {
        return view('super.dashboard')->with('menu',$this->menu());
    }
}
