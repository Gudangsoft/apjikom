<?php

namespace App\Http\Controllers\Account\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\AccountRegisterRequest;
use App\Models\Account;
use App\Models\AccountDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function create()
    {
        if(Auth::guard('account')->check())
        {
            return redirect(route('account.dashboard'));
        }

        return view('account.auth.register');
    }

    public function store(AccountRegisterRequest $request,Account $account,AccountDetail $accountDetail)
    {
        $data = $request->validated();

        /** Account */

        $created = $account->createAccount($data['email'],$data['password']);

        $created->verified();

        $updateName = $created->update(['name'=>$data['nama']]);

        /** Account Detail */

        if(!$created->exists && $updateName)return response()->noContent(200);

        $profile = Arr::except($data,['nama','email','password','profesi']);

        $updateDetail = $accountDetail->completingProfile($profile);

        $created->update(['account_id'=>$updateDetail->id]);

        return response()->noContent($updateDetail->exists?201:200);

    }

}
