<?php

namespace App\Http\Controllers\Admin\Sempro;

use App\Http\Controllers\Controller;
use App\Models\Sempro;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PreviewSertifikat extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,Request $request)
    {
        if(!$sempro->sertifikat_sempro)return response()->noContent();

        $data = [
            'nomor'=>'PA00000/SM090990-AS0000/IX/2025',
            'name'=>"Prof.Dr John Doe Placehoder S.Pd, S.E",
        ];

        $sertifikat = $sempro->sertifikat_sempro;

        $pdf = Pdf::setPaper('a4','landscape')
                    ->loadView('templates.sertifikat',compact('data','sertifikat'));

        if($request->expectsJson())
        {
            return $pdf->download('sertifikat.pdf');
        }
    
        return $pdf->stream('sertifikat.pdf');   
    }
}
