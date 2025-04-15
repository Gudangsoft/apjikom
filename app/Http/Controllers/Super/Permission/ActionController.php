<?php

namespace App\Http\Controllers\Super\Permission;

use App\Facades\Action;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ActionController extends Controller
{
    public function __invoke()
    {
        return response()->json(["data"=>Action::list()]);
    }
}
