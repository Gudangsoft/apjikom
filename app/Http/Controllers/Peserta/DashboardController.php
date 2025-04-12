<?php

namespace App\Http\Controllers\Peserta;

use Illuminate\Http\Request;

class DashboardController extends PesertaRoot
{
    public function index()
    {
        return view('peserta.dashboard')->with('menu',$this->menu());

    }
}
