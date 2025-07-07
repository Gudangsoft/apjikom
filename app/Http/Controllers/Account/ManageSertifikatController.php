<?php

namespace App\Http\Controllers\Account;

use App\Enum\PesertaStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\SearchRequest;
use App\Models\Account;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;

class ManageSertifikatController extends AccountRoot
{
    public function create()
    {
        return view('account.sertifikat')->with('menu',$this->menu());
    }

    public function index(SearchRequest $request)
    {
        /** @var App\Models\Account $user */
        $user = Auth::user();
        
        $peserta = $user->followSempro($request)
                    ->paginate($request->limitPage());
        
        $peserta->getCollection()->transform(function($data){
            
            $data->asosiasi=$data->sempro->asosiasi;
            $data->absent = $data->absen_at ? Carbon::parse($data->absen_at,'UTC')->setTimezone('Asia/Jakarta')->translatedFormat('d F Y H:i') : null; 
            
            return $data;
        });
        
        return response()->json($peserta);
    }
}
