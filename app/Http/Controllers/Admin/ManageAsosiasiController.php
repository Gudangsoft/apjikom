<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\FilterRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManageAsosiasiController extends AdminRoot
{
    public function create()
    {
        return view('admin.asosiasi')->with('menu',$this->menu());
    }

    public function index(FilterRequest $request)
    {
        $user = $request->user();

        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data = Asosiasi::query()
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->when(!$user->super(),fn($q)=>$q->adminArea($user->id))
                ->with(['tipeAsosiasi'])
                ->latest()
                ->paginate($request->limitPage());

        $data->getCollection()->transform(function($data){

            $data->tipe_asosiasi_label=$data->tipeAsosiasi->nama;
            
            return $data;
        });

        return response()->json($data);
    }

    public function show(Asosiasi $asosiasi,Request $request)
    {
        $user = $request->user();

        $data = Asosiasi::query()
                ->when(!$user->super(),fn($q)=>$q->adminArea($user->id))
                ->where('id',$asosiasi->id)
                ->with(['tipeAsosiasi'])
                ->first();

        if($data)
        {
            $data->tipe_asosiasi_label=$data?->tipeAsosiasi->nama;
        }

        return response()->json($data);
        
    }
}
