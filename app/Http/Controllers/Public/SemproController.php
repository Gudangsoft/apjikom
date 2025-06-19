<?php

namespace App\Http\Controllers\Public;

use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Models\Asosiasi;
use App\Models\Sempro;
use Illuminate\Http\Request;

class SemproController extends Controller
{
    public function index(Asosiasi $asosiasi,FilterRequest $request)
    {
        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data = Sempro::select('*')
                ->selectRaw("
                    CASE
                        WHEN tgl_buka <= NOW() AND tgl_selesai >= NOW() THEN 1
                        WHEN tgl_buka > NOW() THEN 2
                        WHEN tgl_selesai < NOW() THEN 3
                        ELSE 4
                    END as status_order
                ")
                ->where('asosiasi_id',$asosiasi->id)
                ->active()
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->when($request->filled('status'),fn($q)=>$q->filterSemproStatus($request->status))
                ->with(['asosiasi:id,nama,logo'])
                ->orderBy('status_order')
                ->orderBY('tgl_buka')
                ->orderBY('tgl_selesai')
                ->paginate($request->limitPage());

        $data->getCollection()->transform(function($data){

            $data->url = route('static.seminar-webinar.show',$data->id);

            $data->labelReader($data);

            return $data;
        });

        return response()->json($data);
    }
}
