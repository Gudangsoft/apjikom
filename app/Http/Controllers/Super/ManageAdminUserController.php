<?php

namespace App\Http\Controllers\Super;

use App\Http\Requests\AdminRequest;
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

    public function store(AdminRequest $request,User $user)
    {
       if($user->createdDefaultAdmin($request))
       {
           return response()->noContent(201);
       }

    }

    public function name()
    {
        
    }
}
