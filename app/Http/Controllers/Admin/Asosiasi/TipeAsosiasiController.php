<?php

namespace App\Http\Controllers\Admin\Asosiasi;

use App\Http\Controllers\Controller;
use App\Models\TipeAsosiasi;
use Illuminate\Http\Request;

class TipeAsosiasiController extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        $data = TipeAsosiasi::all();

        return response()->json(['data'=>$data]);
 
    }
}
