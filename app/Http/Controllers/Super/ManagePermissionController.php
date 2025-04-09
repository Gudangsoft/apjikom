<?php

namespace App\Http\Controllers\Super;

use App\Facades\Action;
use App\Models\ActionPermission;
use App\Models\GroupPermission;
use Illuminate\Http\Request;

class ManagePermissionController extends SuperController
{
    public function all(Request $request,GroupPermission $group)
    {
        $query = $this->foundQuery($request);

        $model = ActionPermission::with(['permissionRole:id,name','permissionUser:id,name','permissionPeserta:id,name']);

        $limit = request('per_page',10);

        $limit = filter_var($limit, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 100]
        ]) ?: 10;

        if($query=='roles')
        {
            $data = $model->where('group_permission_id','=',$group->groupPermissionId('role'))
            ->latest()
                ->paginate($limit);
            
            return response()->json(compact('data'));
        }

        if($query=='users')
        {
            $data = $model->where('grant','!=',false)
                ->where('group_permission_id','=',$group->groupPermissionId('user'))
                ->latest()
                ->paginate($limit);

                return response()->json(compact('data'));

        }

        if($query=='restrict')
        {
            $data = $model->where('grant','!=',true)
            ->where('group_permission_id','=',$group->groupPermissionId('user'))
            ->latest()
            ->paginate($limit);

            return response()->json(compact('data'));
        }

        $data = $model->latest()->paginate($limit);

        return response()->json(compact('data'));

    }

    protected function foundQuery(Request $request): ?string
    {

        $found = $request->query('action');
        
        return ($found && in_array($found,['roles','users','restrict'])) ? $found : null;

    }

    public function create()
    {
        return view('super.permission')->with('menu',$this->menu());
    }

    public function index()
    {
        // $sample = ['admin@add','admin@create','admin@delete','user@list','user@delete','admin@index'];

        $real = Action::list();

        return response()->json(["data"=>$real]);
    }

    public function show($group,$type)
    {
        $permission = ActionPermission::query()
                            ->where('group_permission_id',$group)
                            ->where('permission_type',$type);

        $permission->where('grant',!request()->has('deny'));

        $result = $permission->first()?->makeVisible(['id']);

        return $result ? response()->json(['data'=>['value'=>$result['value'],'id'=>$result['id']]]) : response()->noContent(204);
    }

    public function destroy(ActionPermission $permission)
    {
        if($permission->delete())
        {
            return response()->noContent();
        }
    }
}
