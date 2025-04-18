<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManageProfileController extends PesertaRoot
{
    public function create()
    {
        return view('peserta.profiles')->with('menu',$this->menu());
    }
}
