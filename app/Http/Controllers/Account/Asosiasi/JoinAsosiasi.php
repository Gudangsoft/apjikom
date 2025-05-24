<?php

namespace App\Http\Controllers\Account\Asosiasi;

use App\Http\Controllers\Controller;
use App\Models\Asosiasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JoinAsosiasi extends Controller
{
    /**
     * Handle the incoming request.
     */
    public function __invoke(Asosiasi $asosiasi)
    {
        /** @var App\Models\Account $account */
        $account = Auth::user();

        if($this->checkPivot($account,$asosiasi->id))
        {
            return response()->noContent(204);
        }

        $join = $account->asosiasi()->syncWithoutDetaching([$asosiasi->id]);

        $asosiasi->memberActivity()->create([
            'account_id'=>$account->id,
            'action'=>'join'
        ]);

        return response()->noContent(!!count($join['attached'])?201:200);
    }

    protected function checkPivot($account,$id)
    {
        return $account->asosiasi()->wherePivot('asosiasi_id',$id)->exists();

    }
}
