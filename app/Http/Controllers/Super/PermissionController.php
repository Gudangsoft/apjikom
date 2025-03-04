<?php

namespace App\Http\Controllers\Super;

use App\Facades\Action;
use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Models\ActionPermission;
use App\Models\GroupPermission;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class PermissionController extends Controller
{
    public function index()
    {
        
    }

    public function store(PermissionRequest $permission,ActionPermission $actionPermission)
    {
        $permissionData = $permission->validated();

        $permissionData['value'] = $this->bersihkanJsonPermission($permission->validated('value'));

        // $actionPermission->createPermission(
        //     GroupPermission::find($permissionData['group']),
        // );

        // dd($permissionData);

    }

    protected function bersihkanJsonPermission(string $json)
    {
        $available = Action::list();

        $convertJsonToArrat = json_decode($json,true);

        return array_intersect($available,Arr::flatten($convertJsonToArrat));

    }
}
