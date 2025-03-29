<?php

namespace App\Http\Controllers\Super;

use App\Facades\Action;
use App\Models\ActionPermission;
use Illuminate\Http\Request;

class ManagePermissionController extends SuperController
{
    public function create()
    {
        return view('super.permission')->with('menu',$this->menu());
    }

    public function index()
    {
        $sample = ['admin@add','admin@create','admin@delete','user@list','user@delete','admin@index'];

        $real = Action::list();

        return response()->json(["data"=>$real]);
    }

    public function show($group,$type)
    {
        $permission = ActionPermission::where('group_permission_id',$group)
                            ->where('permission_type',$type)
                            ->first();

        return $permission ? response()->json(['data'=>$permission['value']]) : response()->noContent(204);
    }
}
