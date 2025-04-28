<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Utils;
use App\Http\Requests\AsosiasiRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

class ManageAsosiasiController extends AdminRoot
{
    public function create()
    {
        return view('admin.asosiasi')->with('menu',$this->menu());
    }

    public function index(Request $request)
    {
        $data = Asosiasi::query()
                ->with(['tipeAsosiasi','user:id,name'])
                ->latest()
                ->paginate($request->limitPage());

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

            }
        }

        $asosiasi->update($data);

        return response()->noContent(204);
    }
}
