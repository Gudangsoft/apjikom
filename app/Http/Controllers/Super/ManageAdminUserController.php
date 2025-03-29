<?php

namespace App\Http\Controllers\Super;

use App\Http\Requests\AdminRequest;
use App\Http\Requests\SearchRequest;
use App\Models\Role;
use App\Models\User;

class ManageAdminUserController extends SuperController
{
    public function create()
    {
        return view('super.administrator')->with('menu',$this->menu());
    }
    
    public function index(SearchRequest $request)
    {
        $adminRole = (new Role())->roleId('admin');

        $query = User::query();

        if($request->search)
        {
            $query->where('username','like','%'.$request->search.'%')
                ->orWhere('name','like','%'.$request->search.'%');
        }

        $limit = request('per_page',10);

        $limit = filter_var($limit, FILTER_VALIDATE_INT, [
            'options' => ['min_range' => 1, 'max_range' => 100]
        ]) ?: 10;

        return $query->where('role_id',$adminRole)->latest()->paginate($limit);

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
        if($admin->hasRole('admin') && $admin->update($request->validated()))
        {
            return response()->noContent();            
        }
    }

}
