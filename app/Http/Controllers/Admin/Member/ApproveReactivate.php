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

        if($membership->isNotEmpty())
        {
            if($membership->first()->getMemberStatus() == MemberStatus::REVALIDATE)
            {
                $approve = $asosiasi->account()
                            ->updateExistingPivot($account->id,[
                            'revalidate_at'=>null,
                            'validate_at'=>now()->format('Y-m-d'),
                            'valid_until'=>now()->addMonths($asosiasi->keanggotaan)->format('Y-m-d')
                        ]);

                        $activity = $asosiasi->memberActivity()
                                ->where('account_id',$account->id)
                                ->where('action','revalidate')
                                ->first();

                        $activity?->delete();

                        Asosiasi::logCustom($asosiasi,$account,'renewed',['verficator'=>[
                            'id'=>$user->id,
                            'type'=>get_class($user)
                        ]]);

                return response()->noContent(!!$approve?201:200);
                
            }
        }

    }
}
