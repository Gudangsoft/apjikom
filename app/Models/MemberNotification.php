<?php

namespace App\Models;

use App\Http\Controllers\Admin\Member\NotificationMember;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class MemberNotification extends Model
{
    use HasUlids;

    protected $table = 'member_notification';

    protected $guarded = [];

    protected $visible =[];

    /** Functions */

    public function manageByAdmin()
    {
        /** @var App\Models\User $user */
        $user = Auth::user();

        $asosiasi = null;

        if($users = $user->asosiasi()->where('user_id',$user->id)->get())
        {
            $asosiasi = $users->pluck('id')->toArray();
        }

        if($user->super() && $users = Asosiasi::all())
        {
            $asosiasi = $users->pluck('id')->toArray();
        }
        
        $counter = MemberNotification::select('action')
                    ->selectRaw('count(*) as total')
                    ->groupBy('action')
                    ->whereIn('subject_id',$asosiasi)
                    ->get()
                    ->pluck('total','action');
        if($counter)
        {
            $wantJoin = $counter['want.join'] ?? 0;
            $wantRevalidate = $counter['want.revalidate'] ?? 0;
            $counter['want.join']=$wantJoin;
            $counter['want.revalidate']=$wantRevalidate;
            $counter['total']=$wantJoin+$wantRevalidate;
        }
        
        return $counter;
       
    }

    /** Relationship */

    public function subject()
    {
        return $this->morphTo();
    }

    public function account()
    {
        return $this->belongsTo(Account::class);
    }
}
