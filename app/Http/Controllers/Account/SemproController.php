<?php

namespace App\Http\Controllers\Account;

use App\Enum\PesertaStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Http\Requests\FilterSemproByPeserta;
use App\Models\Sempro;
use Illuminate\Http\Request;

class SemproController extends AccountRoot
{
    public function create()
    {
        return view('account.sempro')->with('menu',$this->menu());
    }

    public function index(FilterSemproByPeserta $request)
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
            ->when($request->filled('mysempro') && $request->mysempro,fn($q)=>$q->hasPeserta($request->user()))
            ->when($request->filled('status'),fn($q)=>$q->filterSemproStatus($request->status))
            ->when($request->filled('id'),fn($q)=>$q->where('id',$request->id))
            ->with('datapeserta')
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
        
            $data->makeHidden(['sertifikat_sempro','kunci_sempro','url_grup_wa','status','sertifikat_sempro_preview']);

                if($data->datapeserta)
                {  
                    $data->datapeserta->status = $data->datapeserta->statusKepesertaan();
                    
                    if($data->datapeserta->status == PesertaStatus::VERIFIED)
                    {
                        $data->makeVisible('url_grup_wa');

                        $data->datapeserta->makeHidden(['payment_document','payment_detail']);
                    }
                }

            return $data;
        });

        return response()->json($data);
    }
}
