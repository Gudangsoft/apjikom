<?php

namespace App\Http\Controllers\Super\Permission;

use App\Http\Controllers\Controller;
use App\Models\GroupPermission;
use Illuminate\Http\Request;

class GroupPermissionController extends Controller
{
    public function index()
    {
        $group = GroupPermission::all(['id','name']);

        return response()->json(['data'=>$group]);
    }
}
