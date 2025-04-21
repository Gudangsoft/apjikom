<?php

namespace App\Http\Controllers\Peserta;

use App\Facades\Menu;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PesertaRoot extends Controller
{
    public function menu()
    {
        return Menu::createMenu()
        ->iconMenu(asset('assets/home.svg'),route('peserta.dashboard'),'Home')
        ->iconMenu(asset('assets/home.svg'),route('peserta.seminars'),'Seminar')
        ->getList();
    }
}
