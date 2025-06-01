<?php

namespace App\Http\Controllers;

use App\Enum\PesertaStatus;
use App\Models\Account;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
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
                        ->when($user instanceof Account,function($q){
                            $q->with(['asosiasi'=>function($query){
                                $query->select(['asosiasi.id','asosiasi.nama','asosiasi.logo']);
                            }]);
                        })
                        ->first();

            if($user instanceof User && $user->hasRole('administrator'))
            {
                $asosiasi = $user->asosiasi()
                                ->select(['id','user_id'])
                                ->wherePivot('user_id',$user->id)
                                ->oldest('asosiasi.created_at')
                                ->get();

                if($asosiasi->count())
                {
                    $profile->asosiasi = $asosiasi->map(function($data){
                            return $data['id'];
                    });
                }
            }

            if($user instanceof Account)
            {
                $profile->asosiasi = $profile?->asosiasi->map(function($data){

                        $data->pivotMemberAsosiasi($data);

                        $data->member_status_label = $data->getMemberStatus();

                        $data->makeHidden('pivot');
                });

            }
        }
        
        return response()->json($profile);

    }
}
