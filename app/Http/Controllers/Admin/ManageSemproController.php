<?php

namespace App\Http\Controllers\Admin;

use App\Actions\Executors\AdminManageSeminar;
use App\Facades\Action;
use App\Facades\Utils;
use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Http\Requests\SearchRequest;
use App\Http\Requests\SemproRequest;
use App\Models\Sempro;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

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
            $startDate = Utils::convertDate($request->validated('startDate'));
            $endDate = Utils::convertDate($request->validated('endDate'));   
        }
        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data = Sempro::query()
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->when($filterDate,fn($q)=>$q->filterDate($startDate,$endDate))
                ->with(['asosiasi'])
                ->latest()
                ->paginate($request->limitPage());

        $data->getCollection()->transform(function($data){
            // $path = $data->takeLogo?->path ? Image::disk()->url($data->takeLogo?->path) : null;
            // $data->logo=$path;
            unset($data->asosiasi);
            $data->asosiasi = $data->asosiasiData?->id;
            $data->asosiasi_label = $data->asosiasiData?->nama;
            $data->jenis_label = $data->jenis==1 ? 'Seminar' : 'Prosiding';
            return $data;
        });

        return response()->json($data);
    }

    public function store(SemproRequest $request)
    {
        $data = $request->validated();

        change_key($data,'asosiasi','asosiasi_id');

        $save = Sempro::create($data);

        return response()->json(['message'=>$save],202);

    }
}
