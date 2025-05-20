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
        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data = Asosiasi::query()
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
