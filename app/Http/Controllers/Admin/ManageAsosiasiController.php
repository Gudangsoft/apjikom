<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Utils;
use App\Http\Requests\AsosiasiRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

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

        $replacerKey = Utils::arrayReplaceKey($saved->refresh()->toArray(),'tipe_asosiasi_id','tipe_asosiasi');

        return $saved ? response()->json(['message'=>$replacerKey],202) : response()->noContent(200);
    }

    public function update(AsosiasiRequest $request,Asosiasi $asosiasi)
    {
        
    }
}
