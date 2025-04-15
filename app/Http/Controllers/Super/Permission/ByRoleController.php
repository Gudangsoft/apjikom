<?php

namespace App\Http\Controllers\Super\Permission;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Models\ActionPermission;
use App\Models\GroupPermission;
use App\Models\Role;
use Illuminate\Http\Request;


class ByRoleController extends Controller
{
    public function __invoke(
        GroupPermission $group,
        Role $role,
        PermissionRequest $permission,
        ActionPermission $actionPermission
    )
    {
        if($actionPermission->createPermission($group,$role,$permission->validatedWithChanges()))
        {
            return response()->noContent(201);
        }
    }

}
