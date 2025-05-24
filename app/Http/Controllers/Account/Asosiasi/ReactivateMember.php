<?php

namespace App\Http\Controllers\Account\Asosiasi;

use App\Enum\MemberStatus;
use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReactivateMember extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Asosiasi $asosiasi)
    {
        /** @var App\Models\Account $account */
        $account = Auth::user();

        $membership = $asosiasi->account()->wherePivot('account_id',$account->id)
                                            ->get();

        if($membership->isNotEmpty())
        {
            if($membership->first()->getMemberStatus()== MemberStatus::REVALIDATE)
            {
                return response()->noContent(204);
            }

            if($membership->first()->getMemberStatus()!== MemberStatus::EXPIRED)
            {
                return response()->json(['message'=>__('message.member_not_expired')],202);
            }

           $update = $asosiasi->account()->updateExistingPivot($account->id,[
            'revalidate_at'=>now()->format('Y-m-d')
           ]);

            $asosiasi->memberActivity()->create([
                'account_id'=>$account->id,
                'action'=>'revalidate'
            ]);

            return response()->noContent($update?201:200);
        }
    }
}
