<?php

namespace App\Http\Controllers\Super;

use App\Facades\Menu;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends SuperController
{
    public function index()
    {
        return view('super.dashboard.index')->with('menu',$this->menu());
    }
}
