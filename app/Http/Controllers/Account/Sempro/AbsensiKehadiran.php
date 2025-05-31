<?php

namespace App\Http\Controllers\Account\Sempro;

use App\Enum\PesertaStatus;
use App\Http\Controllers\Controller;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiKehadiran extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro)
    {
        $account = Auth::user();

        $peserta = $sempro->getPeserta($account);

        if($peserta->statusKepesertaan()==PesertaStatus::VERIFIED && $sempro->isOpenAbsensi())
        {
            $absen = $peserta->update([
                'absen_at'=>now()
            ]);

            return response()->noContent($absen?201:200);
        }

    }
}
