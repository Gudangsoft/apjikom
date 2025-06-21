<?php

namespace App\Http\Controllers\Admin\WebAsosiasi;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class SetProfile extends Controller
{

    protected $availableColumn=['address','maps','email_asosiasi','work_hour'];

    public function update(Asosiasi $asosiasi,Request $request)
    {
        $data = $request->validate([
            'address'=>['sometimes',...Utils::defaultFormLength()],
            'maps'=>['sometimes',...Utils::defaultFormLength()],
            'email_asosiasi'=>['sometimes','email',...Utils::defaultFormLength()],
            'work_hour'=>['sometimes',...Utils::defaultFormLength()]
        ]);

        $asosiasi->hasAdmin($request->user());

        $data['asosiasi_id']=$asosiasi->id;

        $update = $asosiasi->web()
                        ->upsert($data,uniqueBy:['asosiasi_id'],update:$this->availableColumn);
        
        return response()->noContent((bool)$update?204:200);
    }

    public function destroy(Asosiasi $asosiasi,Request $request)
    {
        $asosiasi->hasAdmin($request->user());

        $update = $asosiasi->web->resetWebAsosiasi($this->availableColumn,$asosiasi);

        return response()->noContent($update?204:200);
    }

}
