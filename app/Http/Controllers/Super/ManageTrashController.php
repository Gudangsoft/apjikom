<?php

namespace App\Http\Controllers\Super;

use Illuminate\Http\Request;

class ManageTrashController extends SuperRoot
{
    public function create()
    {
        return view('super.trash')->with('menu',$this->menu());
    }
}
