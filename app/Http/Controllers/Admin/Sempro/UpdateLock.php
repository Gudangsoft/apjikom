<?php

namespace App\Http\Controllers\Admin\Sempro;

use App\Enum\SemproStatus;
use App\Http\Controllers\Controller;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UpdateLock extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,Request $request)
    {
        $sempro->asosiasiManageBy(Auth::user());

        $data = $request->validate([
            'lock'=>['required','boolean']
        ]);

        change_key($data,'lock','kunci_sempro');

        /** Pastikan sempro sedang berlansung */

        if($sempro->checkSemproStatus()!==SemproStatus::ONGOING)
        {
            return response()->json(['message'=>__('message.sempro_not_ongoing')],202);

        }

        $updated = $sempro->update($data);

        return response()->noContent($updated?204:200);

    }
}
