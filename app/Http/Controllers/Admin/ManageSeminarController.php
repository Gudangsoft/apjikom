<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Executors\AdminManageSeminar;
use App\Facades\Action;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class ManageSeminarController extends AdminRoot
{
    public function create()
    {
        return view('admin.sempro')->with('menu',$this->menu());
    }
}
