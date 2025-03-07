<?php

namespace App\Actions\Executors;

use App\Actions\Executor;
use App\Http\Requests\AdminRequest;
use App\Models\User;

class AdminAction extends Executor{

    public function createAdminUser(AdminRequest $request,User $user)
    {

        $user->createdDefaultAdmin($request);
    }

    public function updateAdminUser()
    {
        
    }

    public function deleteAdminUser()
    {
        
    }

    public function listAdminUser()
    {
        
    }

}