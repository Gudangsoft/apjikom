<?php

namespace App\Actions\Executors;

use App\Actions\Executor;
use App\Http\Requests\AdminRequest;
use App\Models\User;

class AdminAction extends Executor{

    public function adminLogin(AdminRequest $request,User $user)
    {
        $user->createdDefaultAdmin($request);
    }
}