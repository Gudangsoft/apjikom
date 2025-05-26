<?php

namespace App\Http\Controllers\Account\Asosiasi;

use App\Enum\MemberStatus;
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

        $dataAsosiasi = $account->asosiasi()
                    ->wherePivot('asosiasi_id',$asosiasi->id)
                    ->first();
                    
        /** Jika member bukan anggota dari asosiasi */

        if(!$dataAsosiasi)return response()->noContent(404);

        /** Jika kartu anggota belum tersedia */

        if(!$dataAsosiasi->kartu_anggota)return response()->json([
            'message'=>'Kartu anggota belum tersedia'
        ],202);
        
        $dataAsosiasi->pivotMemberAsosiasi($dataAsosiasi);
        
        $status = $dataAsosiasi->getMemberStatus();

        /** Jika tidak aktif jangan cetak */

        if($status!==MemberStatus::ACTIVE)return response()->json([
            'message'=>'Status keanggotaan tidak aktif'
        ],202);
        
        $dataAsosiasi->member_status_label= $status;
        
        $dataAsosiasi->makeHidden('pivot');
        
        $data =[
            'No.Anggota'=>$account->detail->kode,
            'nama'=>$account->name,
            'Institusi'=>$account->detail->nama_institusi?:'-',
            'Kontak'=>$account->detail->kontak?:'-',
            'Alamat'=>$account->detail->alamat?:'-',
            'Berlaku'=>$dataAsosiasi->validfor_label,
            'Disahkan'=>$dataAsosiasi->join_label
        ];
        
        $membercard = $dataAsosiasi->kartu_anggota;
        
        $avatar = $account->avatar;
        
        $options = [
            'isRemoteEnabled'=>true,
        ];
        
        $pdf = Pdf::setOptions($options)
                ->setPaper('a4','landscape')
                ->loadView('templates.membercard',compact('data','membercard','avatar'));

        if($request->wantsJson())
        {
            return $pdf->download('membercard.pdf');
        }
        
        return $pdf->stream('membercard.pdf');
    }
}
