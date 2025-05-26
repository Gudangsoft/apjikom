<?php

namespace App\Http\Controllers\Admin\Member;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApproveMember extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Asosiasi $asosiasi,Account $account)
    {
        /** @var App\Models\User $user */

        $user = Auth::user();

        $asosiasi->hasAdmin($user);

        if($asosiasi->alreadyJoined($account))
        {
            return response()->noContent();
        }

        $approve = $asosiasi->account()
                ->updateExistingPivot($account->id,[
                    'joined_at'=>now()->format('Y-m-d'),
                    'validate_at'=>now()->format('Y-m-d'),
                    'valid_until'=>now()->addMonths($asosiasi->keanggotaan)->format('Y-m-d')
                ]);
        
        $account->detail()
                ->update([
                    'kode'=>Utils::codeGenerator('ACC')
                ]);

        $activity = $asosiasi->memberActivity()
                                ->where('account_id',$account->id)
                                ->where('action','join')
                                ->first();
        $activity?->delete();
    
        Asosiasi::logCustom($asosiasi,$account,'joined',['verficator'=>[
            'id'=>$user->id,
            'type'=>get_class($user)
        ]]);

        return response()->noContent(!!$approve?201:200);
    }
}
