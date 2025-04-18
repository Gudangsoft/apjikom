<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManageProfileController extends AdminRoot
{
    public function create()
    {
        return view('admin.profiles')->with('menu',$this->menu());
    }
}
