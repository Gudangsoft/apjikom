<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;

class DashboardController extends AdminRoot
{
    public function create()
    {
        return view('admin.dashboard')->with('menu',$this->menu());
    }
}
