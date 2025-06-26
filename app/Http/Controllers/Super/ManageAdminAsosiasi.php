<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuerySearchRequest;
use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Http\Request;

class ManageAdminAsosiasi extends Controller
{
    public function index(QuerySearchRequest $request)
    {
        $data=User::query()
            ->select(['id','name'])
            ->roleAdmin()
            ->when($request->filled('q'),fn($q)=>$q->search($request->q))
            ->limit(5)
            ->get();

        return response()->json($data);
    }

    public function destroy(Asosiasi $asosiasi,User $user)
    {
        $action = $asosiasi->removeAdmin($asosiasi,$user);

        return response()->noContent(!!$action?204:200);
    }

    public function store(Asosiasi $asosiasi,User $user)
    {
        if($asosiasi->admin()->wherePivot('user_id',$user->id)->exists())
        {
            return response()->noContent(204);
        }

        $action = $asosiasi->addAdmin($asosiasi,$user);

        return response()->noContent(!!count($action['attached'])?201:200);
    }
}
