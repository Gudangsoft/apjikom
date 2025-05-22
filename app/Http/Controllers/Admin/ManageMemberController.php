<?php

namespace App\Http\Controllers\Admin;

use App\Enum\MemberStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Models\Account;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageMemberController extends AdminRoot
{
    public function create()
    {
        return view('admin.members')->with('menu',$this->menu());
    }

    public function index(Asosiasi $asosiasi,FilterRequest $request)
    {
        /** @var App\Models\User $user */
        $user = Auth::user();

        if(!$asosiasi->hasAdmin($user->id))
        {
            return response()->json(['message'=>__('auth.unauthorized')],401);
        }

        $data = $asosiasi
                ->account()
                ->when($request->filled('memberStatus'),fn($q)=>$q->filterMemberStatus($request->memberStatus))
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->orderBy('accounts.name')
                ->paginate($request->limitPage());

            $data->getCollection()->transform(function($data){
                
                $data->validate_at =$data->pivot->validate_at;

                $data->makeHidden('pivot');
                
                return $data;
            });

        return response()->json($data);
    }
    
}
