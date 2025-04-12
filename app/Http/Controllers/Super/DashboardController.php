<?php

namespace App\Http\Controllers\Super;

use Illuminate\Http\Request;

class DashboardController extends SuperRoot
{
    public function index()
    {
        return view('super.dashboard')->with('menu',$this->menu());
    }
}
