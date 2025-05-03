<?php

namespace App\Http\Controllers\Admin\Asosiasi;

use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use Illuminate\Http\Request;

class UpdateStatus extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Asosiasi $asosiasi,Request $request)
    {
        $data = $request->validate([
            'status'=>['required','boolean']
        ]);

        $updated = $asosiasi->update([
            'status'=>$data['status']
        ]);

        return response()->noContent($updated?204:200);

    }
}
