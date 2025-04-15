<?php

namespace App\Http\Controllers\Super\Permission;

use App\Http\Controllers\Controller;
use App\Http\Requests\PermissionRequest;
use App\Models\ActionPermission;
use App\Models\GroupPermission;
use App\Models\Peserta;
use Illuminate\Http\Request;

class RestrictPesertaController extends Controller
{

    public function __invoke(
        GroupPermission $group,
        Peserta $peserta,
        PermissionRequest $permission,
        ActionPermission $actionPermission
    )
    {
        if($actionPermission->createPermission($group,$peserta,$permission->validatedWithChanges(),false))
        {
            return response()->noContent(201);
        }
    }
}
