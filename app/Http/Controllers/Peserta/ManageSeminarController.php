<?php

namespace App\Http\Controllers\Peserta;

use App\Actions\Executors\PesertaSeminar;
use App\Facades\Action;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManageSeminarController extends Controller
{
    public function create()
    {
        return Action::to([PesertaSeminar::class,'scheduleSeminar']);
    }
}
