<?php

namespace App\Http\Controllers;

use App\Models\Account;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdentityController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $user = Auth::user();

        $profile = null;

        if($user instanceof Account || $user instanceof User)
        {
            $profile= $user->query()
                        ->where('id',$user->id)
                        ->with(['takeAvatar'])
                        ->first();
        }

        $profile->avatar = $profile?->takeAvatar?->url;
        
        return response()->json($profile);

    }
}
