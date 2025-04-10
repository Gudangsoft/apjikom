<?php

namespace App\Http\Controllers\Super;

use App\Facades\Action;
use App\Models\ActionPermission;;
use Illuminate\Http\Request;

class ManagePermissionController extends SuperController
{
    public function all(Request $request)
    {
        $validActions = ['roles', 'users', 'restrict'];
        
        $action = $request->query('action');
        
        $data = ActionPermission::with([
                'permissionRole:id,name',
                'permissionUser:id,name',
                'permissionPeserta:id,name',
            ])
            ->when(in_array($action, $validActions), function ($query) use ($action) {
                return match($action) {
                    'roles' => $query->rolePermission(),
                    'users' => $query->userPermission(),
                    'restrict' => $query->restrictPermission(),
                };
            })
            ->latest()
            ->paginate($request->limitPage());
        
        return response()->json(compact('data'));        
    }

    public function create()
    {
        return view('super.permission')->with('menu',$this->menu());
    }

    public function index()
    {
        return response()->json(["data"=>Action::list()]);
    }

    public function show($group,$type)
    {
        $permission = ActionPermission::query()
                        ->where('group_permission_id',$group)
                        ->where('permission_type',$type)
                        ->where('grant',!request()->has('deny'));

        $result = $permission->first()?->makeVisible(['id']);

        return $result ? response()->json(['data'=>['value'=>$result['value'],'id'=>$result['id']]]) 
                        : response()->noContent();
    }

    public function destroy(ActionPermission $permission)
    {
        if($permission->delete())
        {
            return response()->noContent();
        }
    }
}
