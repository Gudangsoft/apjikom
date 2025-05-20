<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\FilterRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class ManageAsosiasiController extends AdminRoot
{
    public function create()
    {
        return view('admin.asosiasi')->with('menu',$this->menu());
    }

    public function index(FilterRequest $request)
    {
        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data = Asosiasi::query()
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->with(['tipeAsosiasi'])
                ->latest()
                ->paginate($request->limitPage());

        $data->getCollection()->transform(function($data){

            $data->tipe_asosiasi_label=$data->tipeAsosiasi->nama;
            
            return $data;
        });

        return response()->json($data);
     }
}
