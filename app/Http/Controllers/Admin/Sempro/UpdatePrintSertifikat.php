<?php

namespace App\Http\Controllers\Admin\Sempro;

use App\Enum\SemproStatus;
use App\Http\Controllers\Controller;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class UpdatePrintSertifikat extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,Request $request)
    {
        $data = $request->validate([
            'status'=>['required','boolean']
        ]);

        $user = Auth::user();

        $sempro->asosiasiManageBy($user);

        /** Jika file sertifikat belum tersedia */

        if(is_null($sempro->sertifikat_sempro))
        {
            return response()->json(['message'=>__('message.sertifikat_not_found')],202);
        }

        /** Jika sempro belum selesai */

        $openDate = Carbon::createFromFormat('d-m-Y',$sempro->tgl_buka);
        $closeDate = Carbon::createFromFormat('d-m-Y',$sempro->tgl_selesai);

        if($sempro->checkSchedule($openDate,$closeDate)!==SemproStatus::EXPIRED)
        {
            return response()->json(['message'=>__('message.sempro_closed_yet')]);
        }

        change_key($data,'status','cetak_sertifikat');

        return response()->noContent($sempro->update($data)?204:200);
    }
}
