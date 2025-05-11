<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Utils;
use App\Http\Requests\AsosiasiRequest;
use App\Models\Asosiasi;
use App\Models\Image;
use Illuminate\Http\Request;

class ManageAsosiasiController extends AdminRoot
{
    public function create()
    {
        return view('admin.asosiasi')->with('menu',$this->menu());
    }

    public function index(Request $request)
    {
        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data = Asosiasi::query()
                ->with(['tipeAsosiasi','takeLogo:id,path'])
                ->latest()
                ->paginate($request->limitPage());

        $data->getCollection()->transform(function($data){

            $path = $data->takeLogo?->path ? Image::disk()->url($data->takeLogo?->path) : null;

            $data->logo=$path;
            $data->tipe_asosiasi_label=$data->tipeAsosiasi->nama;
            
            return $data;
        });

        return response()->json($data);
     }

    public function store(AsosiasiRequest $request,Asosiasi $asosiasi)
    {
        $data = $request->validated();

        unset($data['deskripsi']);

        $saved = $asosiasi->createAsosiasi($data);

        return $saved->exists ? response()->json(['message'=>$saved->refresh()->toArray()],202) 
                            : response()->noContent(200);
    }

    public function update(Asosiasi $asosiasi,AsosiasiRequest $request)
    {
        $data = $request->validated();

        /** Cek link di deskripsi */

        if(array_key_exists('deskripsi',$data))
        {
            Utils::checkImageDeskripsi($asosiasi,$data['deskripsi']);
        }

        return response()->noContent($asosiasi->update($data)?204:200);
    }
}
