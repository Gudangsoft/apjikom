<?php

namespace App\Http\Controllers\Admin\Sempro;

use App\Enum\PesertaStatus;
use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Models\Peserta;
use App\Models\Sempro;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PrintSertifikatPeserta extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Peserta $peserta,Request $request)
    {
        $peserta->sempro->asosiasiManageBy($request->user());

        if(!($peserta->statusKepesertaan()==PesertaStatus::VERIFIED && $peserta->sempro->isReadyPrintSertifikat()))
        {
           return response()->json(['message'=>__('message.certificate_notavailable')],202);
        }

        $account = $peserta->account;

        $nomorSertifikat = Utils::codeSertifikatGenerator($peserta);

        $data = [
            'nomor'=>$nomorSertifikat,
            'name'=>$account->name,
        ];

        $sertifikat = $peserta->sempro->sertifikat_sempro;

        $pdf = Pdf::setPaper('a4','landscape')
                    ->loadView('templates.sertifikat',compact('data','sertifikat'));

        if($request->expectsJson())
        {
            return $pdf->download('sertifikat.pdf');
        }
    
        return $pdf->stream('sertifikat.pdf');
    }
}
