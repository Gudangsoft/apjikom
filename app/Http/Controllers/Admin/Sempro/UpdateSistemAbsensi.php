<?php

namespace App\Http\Controllers\Admin\Sempro;

use App\Http\Controllers\Controller;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpdateSistemAbsensi extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,Request $request)
    {
        $sempro->asosiasiManageBy(Auth::user());

        $data = $request->validate([
            'status'=>['required','boolean']
        ]);

        change_key($data,'status','absensi');

        $updated = $sempro->update($data);

        return response()->noContent($updated?204:200);

    }
}
