<?php

namespace App\Http\Controllers\Super\Permission;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Models\ActionPermission;
use App\Models\GroupPermission;
use App\Models\Role;
use App\Rules\JsonFormatPermission;
use Illuminate\Http\Request;


class ByRoleController extends Controller
{
    public function store(
        GroupPermission $group,
        Role $role,
        PermissionRequest $permission,
        ActionPermission $actionPermission
    )
    {
        $jsonFormat = new JsonFormatPermission;

        $permission->validate(['value'=>[$jsonFormat]]);

        $buatPermission = $actionPermission->createPermission($group,$role,$jsonFormat->getResult());
        
        if($buatPermission){

            return response()->noContent(201);
        }

        return response()->json(['message'=>__('validation.error_create_permission')],400);


    }

}
