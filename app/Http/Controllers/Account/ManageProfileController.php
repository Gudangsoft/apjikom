<?php

namespace App\Http\Controllers\Account;

use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageProfileController extends AccountRoot
{
    public function create()
    {
        return view('account.profiles')->with('menu',$this->menu());
    }

    public function show()
    {
            $data=Account::query()
                    ->where('id',Auth::user()->id)
                    ->with(['detail','asosiasi:id,nama,logo','asosiasi.takeLogo:id,path','takeAvatar'])
                    ->first();
            if($data->asosiasi)
            {
                $data->asosiasi->map(function($data){
                    $data->logo =  $data->takeLogo?->url;
                    $data->validate_at = $data->pivot->validate_at;
                    unset($data['pivot']);
                });
            }

            $data->avatar = $data?->takeAvatar?->url;
            
            return response()->json(['message'=>$data]);
    }
}
