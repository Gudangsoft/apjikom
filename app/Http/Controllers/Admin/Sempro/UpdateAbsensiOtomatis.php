<?php

namespace App\Http\Controllers\Admin\Sempro;

use App\Http\Controllers\Controller;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpdateAbsensiOtomatis extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,Request $request)
    {
        $sempro->asosiasiManageBy(Auth::user());

        $data = $request->validate([
            'open_at'=>['required','date_format:Y-m-d H:i'],
            'close_at'=>['required','date_format:Y-m-d H:i','after:open_at']
        ]);

        change_key($data,'open_at','absensi_open_at');

        change_key($data,'close_at','absensi_close_at');

        if(!$sempro->absensi)
        {
            return response()->json(['message'=>__('message.absensi_not_configure')],202);
        }

        $updated = $sempro->update($data);

        return response()->noContent($updated?204:200);

    }
}
