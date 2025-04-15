<?php

namespace App\Http\Controllers\Share;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchRequest;
use App\Models\Peserta;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index(SearchRequest $request)
    {
        $data = Peserta::query()
                ->rolePeserta()
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->latest()
                ->paginate($request->limitPage());

        return response()->json($data);

    }
}
