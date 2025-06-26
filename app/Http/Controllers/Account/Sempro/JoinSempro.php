<?php

namespace App\Http\Controllers\Account\Sempro;

use App\Enum\SemproRegistrant;
use App\Http\Controllers\Controller;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JoinSempro extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,Request $request)
    {
        $registration = $sempro->openRegistration();

        if($registration!==SemproRegistrant::OPEN)
        {
            return response()->json(['message'=>__('message.sempro_status.'.$registration->value)],202);
        }

        $account = Auth::user();

        if($sempro->peserta()->where('account_id',$account->id)->exists())
        {
            return response()->noContent();
        }

        $joinAction = $sempro->joinSempro($account);

        return response()->noContent($joinAction?201:200);
    }
}
