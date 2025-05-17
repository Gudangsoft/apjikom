<?php

namespace App\Http\Controllers\Super;

use App\Facades\Menu;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuperRoot extends Controller
{
    public function menu()
    {
        return Menu::createMenu()
        ->iconMenu(asset('assets/home.svg'),route('super.dashboard'),'Home')
        ->iconMenu(asset('assets/add-user.svg'),route('super.administrator'),'Administrator')
        ->iconMenu(asset('assets/trash.svg'),route('super.trash'),'Trash')
        // ->iconMenu(asset('assets/permission.svg'),route('super.permission'),'Permission')
        ->getList();
    }
}
