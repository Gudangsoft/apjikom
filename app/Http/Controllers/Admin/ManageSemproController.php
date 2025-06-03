<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Utils;
use App\Http\Requests\FilterRequest;
use App\Http\Requests\SemproRequest;
use App\Models\Asosiasi;
use App\Models\Sempro;
use Illuminate\Support\Facades\Auth;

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
        $data = Sempro::select('*')
                ->selectRaw("
                    CASE
                        WHEN tgl_buka <= NOW() AND tgl_selesai >= NOW() THEN 1
                        WHEN tgl_buka > NOW() THEN 2
                        WHEN tgl_selesai < NOW() THEN 3
                        ELSE 4
                    END as status_order
                ")
                ->when(!$request->user()->super(),fn($q)=>$q->asosiasiAdminArea($request->user()))
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->when($request->filled('status'),fn($q)=>$q->filterSemproStatus($request->status))
                ->when($filterDate,fn($q)=>$q->filterDate($startDate,$endDate))
                ->with(['asosiasi:id,nama,logo'])
                ->withCount(['peserta as total_peserta'=>function($query){
                    $query->whereNotNull('payment_validate_at')
                            ->whereNotNull('approve_by');
                }])
                ->orderBy('status_order')
                ->orderBY('tgl_buka')
                ->orderBY('tgl_selesai')
                ->paginate($request->limitPage());

        $data->getCollection()->transform(function($data){
 
            $data->labelReader($data);

            return $data;
        });

        return response()->json($data);
    }

    public function update(Sempro $sempro,SemproRequest $request)
    {
        $data = $request->validated();

        Asosiasi::findOrFail($data['asosiasi_id'])?->hasAdmin(Auth::user());

        /** Cek link di deskripsi */

        if(array_key_exists('deskripsi',$data))
        {
            Utils::filterImageDeskripsi($sempro,$data['deskripsi']);
        }

        return response()->noContent($sempro->update($data)?204:200);

    }

    public function store(SemproRequest $request,Sempro $sempro)
    {
        $data = $request->validated();

        Asosiasi::findOrFail($data['asosiasi_id'])?->hasAdmin(Auth::user());

        unset($data['deskripsi']);

        $save = $sempro->createSempro($data);

        return $save->exists ? response()->json(['message'=>$save->refresh()],202)
                            : response()->noContent(200);

    }

    public function destroy(Sempro $sempro)
    {
        $sempro->asosiasiManageBy(Auth::user());

        return response()->noContent($sempro->delete()?204:200);
    }
}
