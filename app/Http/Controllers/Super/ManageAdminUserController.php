<?php

namespace App\Http\Controllers\Super;

use App\Actions\Executors\AdminAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminRequest;
use App\Models\User;

class ManageAdminUserController extends Controller
{
    public function store(AdminRequest $request,AdminAction $admin,User $user)
    {
        $admin->createAdminUser($request,$user);

        return response()->noContent(201);
    }
}
