<?php

namespace App\Http\Controllers\Admin;

use App\Enum\MemberStatus;
use App\Facades\Utils;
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

        $asosiasi->hasAdmin($user);

        $data = $asosiasi
                ->account()
                ->with(['detail','asosiasi:id,nama,logo,kartu_anggota'])
                ->when($request->filled('memberStatus'),fn($q)=>$q->filterMemberStatus($request->memberStatus))
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->orderBy('accounts.name')
                ->paginate($request->limitPage());

            $data->getCollection()->transform(function($data){

            if($data->asosiasi)
            {
                $data->asosiasi->map(function($data){

                    $data->pivotMemberAsosiasi($data);

                    $status =  $data->getMemberStatus();
                    
                    $data->member_status_label= $status;
                    
                    if($status == MemberStatus::ACTIVE)
                    {
                        $data->membercard = $data->kartu_anggota;
                    }

                    $data->makeHidden('pivot');
                });
            }
                
                $data->pivotMemberAsosiasi($data);

                $data->member_status_label=$data->getMemberStatus();

                $data->makeHidden('pivot');
                
                return $data;
            });

        return response()->json($data);
    }
    
}
