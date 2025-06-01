<?php

namespace App\Http\Controllers\Admin;

use App\Enum\MemberStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterMemberByAdmin;
use App\Models\Account;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageMemberController extends AdminRoot
{
    public function create()
    {
        return view('admin.members')->with('menu',$this->menu());
    }

    public function index(FilterMemberByAdmin $request)
    {
        /** @var App\Models\User $user */
        $user = Auth::user();

        $data = Account::query()
                    ->with(['detail'])
                    ->whereHas('asosiasi')
                    ->manageByAdmin($user,$request)
                    ->when($request->filled('memberStatus'),fn($q)=>$q->filterMemberStatus($request->memberStatus))
                    ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                    ->orderBy('name')
                    ->paginate($request->limitPage());  

            $data->getCollection()->transform(function($data){

                if($data->asosiasi)
                {
                    $data->asosiasi->map(function($data){

                        $data->pivotMemberAsosiasi($data);

                        $status =  $data->getMemberStatus();
                        
                        $data->member_status_label= $status;

                        $data->makeHidden('pivot');
                    });
                }
                
                return $data;
            });

        return response()->json($data);
    }
    
}
