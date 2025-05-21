<?php

namespace App\Http\Controllers\Super;

use App\Http\Requests\AdminRequest;
use App\Http\Requests\SearchRequest;
use App\Models\User;

class ManageAdminUserController extends SuperRoot
{
    public function create()
    {
        return view('super.administrator')->with('menu',$this->menu());
    }
    
    public function index(SearchRequest $request,User $user)
    {
        $data = $user->query()
            ->roleAdmin()
            ->when($request->filled('search'),fn($q)=>$q->search($request->search))
            ->with(['asosiasi:id,nama,logo'])
            ->latest()
            ->paginate($request->limitPage());
        return response()->json($data);
    }

    public function store(AdminRequest $request,User $user)
    {
       if($user->createdDefaultAdmin($request))
       {
           return response()->noContent(201);
       }
    }
    
    public function update(User $admin,AdminRequest $request)
    {
        if($admin->hasRole('administrator') && $admin->update($request->validated()))
        {
            return response()->noContent();            
        }
    }

}
