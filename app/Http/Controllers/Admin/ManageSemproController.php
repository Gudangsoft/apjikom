<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Utils;
use App\Http\Requests\FilterRequest;
use App\Http\Requests\SemproRequest;
use App\Models\Sempro;
use Illuminate\Support\Facades\DB;

class ManageSemproController extends AdminRoot
{
    public function create()
    {
        return view('admin.sempro')->with('menu',$this->menu());
    }

    public function index(FilterRequest $request)
    {
        
        $filterDate = $request->filled('startDate') && $request->filled('endDate');

        if($filterDate)
        {
            $startDate = Utils::indoUtc($request->validated('startDate'));
            $endDate = Utils::indoUtc($request->validated('endDate'));   
        }

        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data = Sempro::query()
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->when($filterDate,fn($q)=>$q->filterDate($startDate,$endDate))
                ->with(['asosiasi:id,nama,logo','takeBrosur:id,path','asosiasi.takeLogo:id,path'])
                ->latest()
                ->paginate($request->limitPage());

        $data->getCollection()->transform(function($data){
            
            $data->asosiasi_logo =  $data->asosiasi->takeLogo?->url;
            $data->asosiasi_label = $data->asosiasi_label;
            $data->jenis_label = $data->jenis==1 ? 'Seminar' : 'Prosiding';
            $data->brosur = $data->takeBrosur?->url;
            $data->brosur_preview = $data->takeBrosur?->url_preview;
            return $data;
        });

        return response()->json($data);
    }

    public function update(Sempro $sempro,SemproRequest $request)
    {
        $data = $request->validated();

        /** Cek link di deskripsi */

        if(array_key_exists('deskripsi',$data))
        {
            Utils::checkImageDeskripsi($sempro,$data['deskripsi']);
        }

        return response()->noContent($sempro->update($data)?204:200);

    }

    public function store(SemproRequest $request,Sempro $sempro)
    {
        $data = $request->validated();

        unset($data['deskripsi']);

        $save = $sempro->createSempro($data);

        return $save->exists ? response()->json(['message'=>$save->refresh()],202)
                            : response()->noContent(200);

    }
}
