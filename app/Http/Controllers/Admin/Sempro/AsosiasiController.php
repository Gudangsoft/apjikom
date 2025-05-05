<?php

namespace App\Http\Controllers\Admin\Sempro;

use App\Http\Controllers\Controller;
use App\Http\Requests\QuerySearchRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class AsosiasiController extends Controller
{
    public function __invoke(QuerySearchRequest $request)
    {
        $data = Asosiasi::select(['id','nama'])
                ->when($request->filled('q'),fn($q)=>$q->search($request->q))
                ->latest()
                ->limit(15)
                ->get();

        return response()->json(['message'=>$data]);
    }
}
