<?php

namespace App\Http\Controllers\Admin\Member;

use App\Enum\MemberStatus;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApproveReactivate extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Asosiasi $asosiasi,Account $account)
    {
        /** @var App\Models\User $user */
        
        $user = Auth::user();
        
        $asosiasi->hasAdmin($user);

        $membership = $asosiasi->account()->wherePivot('account_id',$account->id)->get();

        if($membership->isNotEmpty() && $membership->first()->getMemberStatus() == MemberStatus::REVALIDATE)
        {
            $approve = $asosiasi->reactivateMember($account);

            return response()->noContent(!!$approve?201:200);   
        }

    }
}
