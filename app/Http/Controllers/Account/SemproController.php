<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Models\Sempro;
use Illuminate\Http\Request;

class SemproController extends AccountRoot
{
    public function create()
    {
        return view('account.sempro')->with('menu',$this->menu());
    }

    public function index(FilterRequest $request)
    {
        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data = Sempro::query()
                ->select('*')
                ->selectRaw("
                    CASE
                        WHEN tgl_buka <= NOW() AND tgl_selesai >= NOW() THEN 1
                        WHEN tgl_buka > NOW() THEN 2
                        WHEN tgl_selesai < NOW() THEN 3
                        ELSE 4
                    END as status_order
                ")
            ->active()
            ->when($request->filled('search'),fn($q)=>$q->search($request->search))
            ->orderBy('status_order')
            ->paginate($request->limitPage());

        $data->getCollection()->transform(function($data){

            $data->labelReader($data);
        
            $data->makeHidden(['sertifikat_sempro','url_grup_wa','kunci_sempro','status','sertifikat_sempro_preview']);

            return $data;
        });

        return response()->json($data);
    }
}
