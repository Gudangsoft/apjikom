<?php

namespace App\Http\Controllers\Admin\Member;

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

        $approve = $asosiasi->approveMember($account);

        return response()->noContent(!!$approve?201:200);
    }
}
