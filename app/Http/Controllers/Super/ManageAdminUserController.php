<?php

namespace App\Http\Controllers\Super;

use App\Actions\Executors\AdminAction;
use App\Http\Requests\AdminRequest;
use App\Models\Role;
use App\Models\User;

class ManageAdminUserController extends SuperController
{
    public function create()
    {
        return view('super.administrator')->with('menu',$this->menu());
    }
    
    public function index()
    {
        return 'tester';
    }

    public function store(AdminRequest $request,AdminAction $admin,User $user)
    {
        $admin->createAdminUser($request,$user);

        return response()->noContent(201);
    }

    public function name()
    {
        
    }
}
