<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LibrariesController extends Controller
{
    public function index(Request $request)
    {
        $data = auth()->user()->image()
                ->select(['id','path'])
                ->paginate($request->limitPage());

        return response()->json($data);
    }
}
