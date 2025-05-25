<?php

namespace App\Http\Controllers\Super;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\AsosiasiRequest;
use App\Http\Requests\FilterRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class ManageAsosiasiController extends SuperRoot
{
    public function create()
    {
        return view('super.asosiasi')->with('menu',$this->menu());
    }

    public function index(FilterRequest $request)
    {
        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data = Asosiasi::query()
        ->when($request->filled('search'),fn($q)=>$q->search($request->search))
        ->with(['tipeAsosiasi','admin:id,name,avatar'])
        ->latest()
        ->paginate($request->limitPage());
        
        $data->getCollection()->transform(function($data){
            
            $data->tipe_asosiasi_label=$data->tipeAsosiasi->nama;

            $data->membercard = $data?->kartu_anggota;
            
            $data->admin->makeHidden('pivot');
            
            return $data;
        });
        
        return response()->json($data);
    }

    public function destroy(Asosiasi $asosiasi)
    {
        return response()->noContent($asosiasi->delete()?204:200);
    }

    public function update(Asosiasi $asosiasi,AsosiasiRequest $request)
    {
        $data = $request->validated();

        /** Cek link di deskripsi */

        if(array_key_exists('deskripsi',$data))
        {
            Utils::filterImageDeskripsi($asosiasi,$data['deskripsi']);
        }

        return response()->noContent($asosiasi->update($data)?204:200);
    }

    public function store(AsosiasiRequest $request,Asosiasi $asosiasi)
    {
        $data = $request->validated();

        unset($data['deskripsi']);

        $saved = $asosiasi->createAsosiasi($data);

        return $saved->exists ? response()->json(['message'=>$saved->refresh()->toArray()],202) 
                            : response()->noContent(200);
    }
}
