<?php

namespace App\Http\Controllers\Sempro;

use App\Enum\PesertaStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\ImageRequest;
use App\Models\PesertaAbsensi;
use App\Models\Sempro;
use Illuminate\Http\Request;

class AbsensiViaImage extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,ImageRequest $request)
    {
        $image = $request->validated('image');

        /** @var App\Models\Account $account */
        $account = $request->user();

        $peserta = $sempro->getPeserta($account);

        if($peserta->statusKepesertaan()==PesertaStatus::VERIFIED && $sempro->isOpenAbsensi())
        {
            $absen = $peserta->update([
                'absen_at'=>now()
            ]);

            $absensi = $sempro->absensiPeserta($image);

            if($absensi)
            {
                PesertaAbsensi::updateOrCreate(
                    ['sempro_id'=>$sempro->id,'account_id'=>$account->id],
                    ['image'=>$absensi]
                );
            }

            return response()->noContent($absen?201:200);
        }
    }
}
