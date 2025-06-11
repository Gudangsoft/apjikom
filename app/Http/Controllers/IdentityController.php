<?php

namespace App\Http\Controllers;

use App\Contracts\Identiable;
use App\Enum\PesertaStatus;
use App\Models\Account;
use App\Models\User;
use Illuminate\Foundation\Auth\User as AuthUser;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class IdentityController extends Controller
{
    protected $user = null;

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        /** @var \App\Contracts\Identiable $user */
        $user = Auth::user();

        return response()->json($this->getIdentity($user));

        // $profile = null;

        // if($user instanceof Account || $user instanceof User)
        // {

        //     $profile= $user->query()
        //                 ->where('id',$user->id)
        //                 ->when($user instanceof Account,function($q){
        //                     $q->with(['asosiasi'=>function($query){
        //                         $query->select(['asosiasi.id','asosiasi.nama','asosiasi.logo']);
        //                     }]);
        //                 })
        //                 ->first();

        //     if($user instanceof User && $user->hasRole('administrator'))
        //     {
        //         $asosiasi = $user->asosiasi()
        //                         ->select(['id','user_id'])
        //                         ->wherePivot('user_id',$user->id)
        //                         ->oldest('asosiasi.created_at')
        //                         ->get();

        //         if($asosiasi->count())
        //         {
        //             $profile->asosiasi = $asosiasi->map(function($data){
        //                     return $data['id'];
        //             });
        //         }
        //     }

        //     if($user instanceof Account)
        //     {
        //         $profile->asosiasi = $profile?->asosiasi->map(function($data){

        //                 $data->pivotMemberAsosiasi($data);

        //                 $data->member_status_label = $data->getMemberStatus();

        //                 $data->makeHidden('pivot');
        //         });

        //     }
        // }
        
        // return response()->json($profile);

    }

    public function getIdentity(Identiable $user)
    {
        return $user->getIdentity();
    }
}
