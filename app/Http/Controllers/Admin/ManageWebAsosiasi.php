<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class ManageWebAsosiasi extends AdminRoot
{
    /**
     * Handle the incoming request.
     */
    public function create(Asosiasi $asosiasi,Request $request)
    {
        $asosiasi->hasAdmin($request->user());

        return view('admin.website-asosiasi')->with('menu',$this->menu());
    }

    public function index(Asosiasi $asosiasi,Request $request)
    {
        $asosiasi->hasAdmin($request->user());

        $configurations = $asosiasi->web;

        return response()->json(['message'=>$configurations]);
    }
}
