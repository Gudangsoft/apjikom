<?php

namespace App\Http\Controllers\Account\Picture;

use App\Enum\PesertaStatus;
use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\ImageLargeRequest;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class UploadProofPayment extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,Request $request)
    {
        $data = Validator::make($request->all(),[
            'image'=>(new ImageLargeRequest())->rules(),
            'payment_detail'=>['sometimes',...Utils::defaultFormLength()]
        ])->validated();

        $account = Auth::user();

        if(!$sempro->hasPeserta($account)->exists())
        {
            return response()->noContent(200);
        }

        $peserta = $sempro->getPeserta($account);

        if($peserta->statusKepesertaan()==PesertaStatus::VERIFIED)
        {
            return response()->noContent();
        }

        $url = $peserta->updateProofPayment($data,$sempro);

        return response()->noContent($url?201:200);
    }
}
