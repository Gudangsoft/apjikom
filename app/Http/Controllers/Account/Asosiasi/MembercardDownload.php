<?php

namespace App\Http\Controllers\Account\Asosiasi;

use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class MembercardDownload extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Asosiasi $asosiasi,Request $request)
    {
        /** @var App\Models\Account $account */
        $account = $request->user();

        $member = $asosiasi->isMemberActive($account);

        /** Jika kartu anggota belum tersedia */

        if(!$asosiasi->kartu_anggota)return response()->json([
            'message'=>'Kartu anggota belum tersedia'
        ],202);
        
        $member->member_status_label= $member->getMemberStatus();

        $member->pivotMemberAsosiasi($member);
                
        $data =[
            'No.Anggota'=>$member->detail->kode,
            'Nama'=>$member->name,
            'Institusi'=>$member->detail->nama_institusi?:'-',
            'Kontak'=>$member->detail->kontak?:'-',
            'Alamat'=>$member->detail->alamat?:'-',
            'Berlaku'=>$member->validfor_label,
            'Disahkan'=>$member->join_label
        ];
        
        $membercard = $asosiasi->kartu_anggota;
        
        $avatar = $account->avatar;
        
        $pdf = Pdf::setPaper('a4','landscape')
                    ->loadView('templates.membercard',compact('data','membercard','avatar'));

        if($request->wantsJson())
        {
            return $pdf->download('membercard.pdf');
        }
        
        return $pdf->stream('membercard.pdf');
    }
}
