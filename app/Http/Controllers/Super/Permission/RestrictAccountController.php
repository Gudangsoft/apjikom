<?php

namespace App\Http\Controllers\Super\Permission;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Models\ActionPermission;
use App\Models\GroupPermission;
use App\Models\Account;
use Illuminate\Http\Request;

class RestrictAccountController extends Controller
{

    public function __invoke(
        GroupPermission $group,
        Account $account,
        PermissionRequest $permission,
        ActionPermission $actionPermission
    )
    {
        if($actionPermission->createPermission($group,$account,$permission->validatedWithChanges(),false))
        {
            return response()->noContent(201);
        }
    }
}
