<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FilterPesertaByAdmin;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ManagePesertaController extends AdminRoot
{
    public function create()
    {
        return view('admin.peserta')->with('menu',$this->menu());
    }

    public function index(FilterPesertaByAdmin $request)
    {
        $user= Auth::user();

        $data = Peserta::query()
                    ->select('peserta.*') // to avoid column conflict
                    ->join('accounts', 'accounts.id', '=', 'peserta.account_id')
                    ->with(['sempro','account','account.detail'])
                    ->manageByAdmin($user,$request)
                    ->when($request->filled('search'),fn($q)=>$q->search($request->validated('search')))
                    ->when($request->filled('pesertaStatus'),fn($q)=>$q->pesertaStatus($request->validated('pesertaStatus')))
                    ->orderBY('created_at','desc')
                    ->orderBY('updated_at','desc')
                    ->orderBy('accounts.name')
                    ->paginate();

                    $data->getCollection()->transform(function($data){
                        $data->status = $data->statusKepesertaan();

                        return $data;
                    });

        return response()->json($data);
    }
}

