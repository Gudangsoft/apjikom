<?php

namespace App\Http\Controllers\Account;

use App\Facades\Menu;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AccountRoot extends Controller
{
    public function menu()
    {
        return Menu::createMenu()
        ->iconMenu(asset('assets/home.svg'),route('account.dashboard'),'Home')
        ->iconMenu(asset('assets/asosiasi.svg'),route('account.asosiasi'),'Asosiasi')
        ->iconMenu(asset('assets/presentation.svg'),route('account.sempro'),'Seminar & prosiding')
        ->iconMenu(asset('assets/sertifikat.svg'),route('account.sertifikat'),'Sertifikat')
        ->getList();
    }
}
