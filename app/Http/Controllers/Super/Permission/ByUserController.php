<?php

namespace App\Http\Controllers\Super\Permission;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Models\ActionPermission;
use App\Models\GroupPermission;
use App\Models\User;
use Illuminate\Http\Request;

class ByUserController extends Controller
{
    public function store(
        GroupPermission $group,
        User $user,
        PermissionRequest $permission,
        ActionPermission $actionPermission
    )
    {
        if($actionPermission->createPermission($group,$user,$permission->validatedWithChanges()))
        {
            return response()->noContent(201);
        }
    }

    public function destroy(
        GroupPermission $group,
        User $user,
        PermissionRequest $permission,
        ActionPermission $actionPermission
    )
    {
        if($actionPermission->createPermission($group,$user,$permission->validatedWithChanges(),false))
        {
            return response()->noContent(201);
        }
    }
}
