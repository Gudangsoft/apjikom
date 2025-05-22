<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuerySearchRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class ShareAsosiasiController extends Controller
{
    public function __invoke(QuerySearchRequest $request)
    {
        $user = $request->user();

        $data = Asosiasi::select(['id','nama'])
                ->when(!$user->super(),fn($q)=>$q->adminArea($user->id))
                ->when($request->filled('q'),fn($q)=>$q->search($request->q))
                ->latest()
                ->limit(15)
                ->get();

        return response()->json(['message'=>$data]);
    }
}
