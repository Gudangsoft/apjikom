<?php

namespace App\Http\Controllers\Admin\WebAsosiasi;

use App\Enum\WebConfigName;
use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class SetSocmed extends Controller
{
    public function update(Asosiasi $asosiasi,Request $request)
    {
        $asosiasi->hasAdmin($request->user());

        $data = $request->validate([
            'socmed'=>['required','array'],
            'socmed.facebook'=>['nullable','url',...Utils::defaultFormLength()],
            'socmed.instagram'=>['nullable','url',...Utils::defaultFormLength()],
            'socmed.twitter'=>['nullable','url',...Utils::defaultFormLength()],
            'socmed.linkedin'=>['nullable','url',...Utils::defaultFormLength()],
            'socmed.youtube'=>['nullable','url',...Utils::defaultFormLength()],
        ]);   

        $socmed = [
            'asosiasi_id'=>$asosiasi->id,
            'socmed'=>json_encode($data)
        ];

        $update = $asosiasi->setConfigWeb($asosiasi,WebConfigName::SOCMED,$socmed,['socmed']);

        return response()->noContent((bool)$update?204:200);

    }

    public function destroy(Asosiasi $asosiasi,Request $request)
    {
        $asosiasi->hasAdmin($request->user());

        $update = $asosiasi->web->resetWebAsosiasi(['socmed'],$asosiasi,WebConfigName::SOCMED);

        return response()->noContent($update?204:200);
    }
}
