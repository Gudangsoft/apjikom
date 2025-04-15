<?php

namespace App\Http\Controllers\Peserta;

use Illuminate\Http\Request;

class DashboardController extends PesertaRoot
{
    public function create(Request $request)
    {
        $request->session()->put('newUser',true);
    
        return view('peserta.dashboard')->with('menu',$this->menu());
    }
}
