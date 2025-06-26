<?php

namespace App\Http\Controllers\Admin\Peserta;

use App\Enum\PesertaStatus;
use App\Http\Controllers\Controller;
use App\Models\Account;
use App\Models\Sempro;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApprovePeserta extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Sempro $sempro,Account $account)
    {
        /** @var App\Models\User $user */

        $user = Auth::user();

        $sempro->asosiasiManageBy($user);

        $peserta = $account->pesertaFromSempro($sempro);
        
        if($peserta->statusKepesertaan()==PesertaStatus::PAYMENT_VERIFICATION)
        {
           return response()->noContent($peserta->verify($sempro,$account)?204:200);
        }

    }
}
