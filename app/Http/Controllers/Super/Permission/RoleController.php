<?php

namespace App\Http\Controllers\Super\Permission;

use App\Http\Controllers\Controller;
use App\Models\Role;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function index()
    {
        $roles = Role::where('name','!=','superuser')->get(['id','name']);

        return response()->json(["data"=>$roles]);
    }
}
