<?php

namespace App\Http\Controllers\Admin;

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
            unset($data->takeLogo);
            return $data;
        });

        return response()->json($data);
     }

    public function store(AsosiasiRequest $request,Asosiasi $asosiasi)
    {
        $saved = $asosiasi->createAsosiasi($request);

        $result = $saved->refresh()->toArray();

        change_key($result,'tipe_asosiasi_id','tipe_asosiasi');

        return $saved ? response()->json(['message'=>$result],202) : response()->noContent(200);
    }

    public function update(Asosiasi $asosiasi,AsosiasiRequest $request)
    {
        $data = $request->validated();

        change_key($data,'tipe_asosiasi','tipe_asosiasi_id');

        /** Cek link di deskripsi */

        if($deskripsi = $request->validated('deskripsi'))
        {
            preg_match_all('/!\[.*?\]\((.*?)\)/', $deskripsi, $matches);

            $links = $matches[1] ?? [];

            if(count($links))
            {
                $asosiasi->checkImageDeskripsi($links);

            }else
            {
                $asosiasi->deleteImageIfExists();
            }
        }

        return response()->noContent($asosiasi->update($data)?204:200);
    }
}
