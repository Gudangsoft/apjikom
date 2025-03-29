<?php

namespace App\Http\Controllers\Share;

use App\Http\Controllers\Controller;
use App\Http\Requests\SearchRequest;
use App\Models\Peserta;
use App\Models\Role;
use Illuminate\Http\Request;

class PesertaController extends Controller
{
    public function index(SearchRequest $request)
    {
        $pesertaRole = (new Role())->roleId('peserta');

        $query = Peserta::query();

        if($request->search)
        {
            $query->where('email','like','%'.$request->search.'%')
                ->orWhere('name','like','%'.$request->search.'%');
        }

        return $query->where('role_id',$pesertaRole)->latest()->paginate();
    }
}
