<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManageMemberController extends AdminRoot
{
    public function create()
    {
        return view('admin.members')->with('menu',$this->menu());
    }
    
}
