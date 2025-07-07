<?php

namespace App\Http\Controllers\Account;

use App\Http\Controllers\Controller;
use App\Http\Requests\FilterRequest;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AsosiasiController extends AccountRoot
{

    public function create()
    {
        return view('account.asosiasi')->with('menu',$this->menu());
    }

    public function index(FilterRequest $request)
    {
        /** @var \Illuminate\Pagination\LengthAwarePaginator $data */
        $data = Asosiasi::query()
                ->with(['account'=>function($q)use($request){
                    $q->where('member_asosiasi.account_id',$request->user()->id);
                }])
                ->when($request->filled('search'),fn($q)=>$q->search($request->search))
                ->latest()
                ->paginate($request->limitPage());

        $data->getCollection()->transform(function($data){
            
            $data->tipe_asosiasi_label=$data->tipeAsosiasi->nama;

            $data->membership = null;

            $data->makeHidden('account');

            if(count($data->account))
            {
                $data->membership = $data->account->first()->getMemberStatus();
            }
            
            return $data;
        });

        return response()->json($data);
    }
}
