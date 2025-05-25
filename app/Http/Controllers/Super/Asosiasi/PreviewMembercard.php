<?php

namespace App\Http\Controllers\Super\Asosiasi;

use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PreviewMembercard extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Asosiasi $asosiasi,Request $request)
    {
        if(!$asosiasi->kartu_anggota)return response()->noContent();

        $data =[
            'No.Anggota'=>'SM012345678',
            'nama'=>'John Doe',
            'Institusi'=>'University of anonymous',
            'Kontak'=>'08123456789',
            'Alamat'=>'Jalan cinta damai blok A/90 area VIP, Kec.Sembarang, Kab.Mungkin saja, Kota. Apa saja 5012345',
            'Berlaku'=>'01 Januari 2020 - 01 Desember 2021',
            'Disahkan'=>'01 Januari 2020'
        ];
    
        $options = [
            'isRemoteEnabled'=>true,
        ];

        $membercard = $asosiasi->kartu_anggota;

        $avatar = asset('assets/placeholders/avatar.png');
        
        $pdf = Pdf::setOptions($options)
                ->setPaper('a4','landscape')
                ->loadView('templates.membercard',compact('data','membercard','avatar'));

        if($request->expectsJson())
        {
            return $pdf->download('membercard.pdf');
        }
    
        return $pdf->stream('membercard.pdf');
    }
}
