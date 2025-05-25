<?php

namespace App\Http\Controllers\Account;

use App\Enum\MemberStatus;
use App\Http\Requests\AccountRegisterRequest;
use App\Models\Account;
use App\Models\AccountDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class ManageProfileController extends AccountRoot
{
    public function create()
    {
        return view('account.profiles')->with('menu',$this->menu());
    }

    public function update(Request $request)
    {
        $data = Validator::make($request->input(),
            Arr::except(AccountRegisterRequest::baseRules(),['email','password','referensi','profesi'])
            )->validated();

        /** @var App\Models\Account $account */    
        $account = Auth::user();

        $account->update([
            'name'=>$data['nama']
        ]);

        unset($data['nama']);

        $updateDetail= $account->detail->update($data);

        return response()->noContent($updateDetail?204:200);

    }

    public function show()
    {
            $data=Account::query()
                    ->where('id',Auth::user()->id)
                    ->with(['detail','asosiasi:id,nama,logo,kartu_anggota'])
                    ->first();
            if($data->asosiasi)
            {
                $data->asosiasi->map(function($data){

                    $data->pivotMemberAsosiasi($data);

                    $status =  $data->getMemberStatus();
                    
                    $data->member_status_label= $status;
                    
                    if($status == MemberStatus::ACTIVE)
                    {
                        $data->membercard = $data->kartu_anggota;
                    }

                    $data->makeHidden('pivot');
                });
            }
            
            return response()->json(['message'=>$data]);
    }
}
