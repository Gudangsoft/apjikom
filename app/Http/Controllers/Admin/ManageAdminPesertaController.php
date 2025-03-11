<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AkunPeserta;
use App\Models\Peserta;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class ManageAdminPesertaController extends Controller
{
    public function store(AkunPeserta $request,Role $role)
    {
        $peserta = $request->validated();

        $peserta['role_id']=$role->typeRole('peserta')->getId();

        $peserta['password']=Hash::make('peserta');

        if(Peserta::create($peserta))
        {
            return response()->noContent(201);
        }


    }
}
