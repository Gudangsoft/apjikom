<?php

namespace App\Http\Controllers\Admin\WebAsosiasi;

use App\Enum\WebConfigName;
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
            'maps'=>['sometimes','string',function ($attribute, $value, $fail) {
                    // Check if it contains an <iframe> with src attribute
                    if (!preg_match('/<iframe\s+[^>]*src=["\']([^"\']+)["\'][^>]*><\/iframe>/i', $value, $matches)) {
                        return $fail("The $attribute must contain a valid iframe.");
                    }

                    $src = $matches[1]; // Get the iframe src

                    // Validate it's from Google Maps
                    if (!preg_match('/^https:\/\/www\.google\.com\/maps\/embed\?/', $src)) {
                        return $fail("Only Google Maps iframe embeds are allowed.");
                    }
            }],
            'email_asosiasi'=>['sometimes','email',...Utils::defaultFormLength()],
            'work_hour'=>['sometimes',...Utils::defaultFormLength()]
        ]);

        $asosiasi->hasAdmin($request->user());

        if(isset($data['maps']))
        {
            $data['maps'] = strip_tags($data['maps'],'<iframe>');
        }

        $data['asosiasi_id']=$asosiasi->id;
    
        $update = $asosiasi->setConfigWeb($asosiasi,WebConfigName::PROFILE,$data,$this->availableColumn);
        
        return response()->noContent((bool)$update?204:200);
    }

    public function destroy(Asosiasi $asosiasi,Request $request)
    {
        $asosiasi->hasAdmin($request->user());

        $update = $asosiasi->web->resetWebAsosiasi($this->availableColumn,$asosiasi,WebConfigName::PROFILE);

        return response()->noContent($update?204:200);
    }

}
