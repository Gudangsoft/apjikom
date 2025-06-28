<?php

namespace App\Models;

use App\Enum\ActivityMember;
use App\Enum\LogAction;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class ActivityRecord extends Model
{
    use HasUlids;

    protected $table = 'activity_log';

    protected $guarded=[];

    protected $visible = ['activity','initiator'];

    const UPDATED_AT = null;

    /** Relationship */

    public function subject():MorphTo
    {
        return $this->morphTo();
    }

    public function actor():MorphTo
    {
        return $this->morphTo('actor','actor_type','actor_id');
    }

    /** Scope query */

    public function scopeDashboardAdmin($query)
    {
        return $query
            ->where('actor_id','!=','system')
            ->whereIn('action',[
            LogAction::LOGIN_USER->value,
            LogAction::PROOF_PAYMENT_SEMPRO->value,
            LogAction::ACCOUNT_VERIFIED_EMAIL->value,
            LogAction::PUBLISHED_SEMPRO->value,
            ActivityMember::WANT_JOIN->value,
            ActivityMember::WANT_SEMPRO->value,
            ActivityMember::WANT_REVALIDATE->value,
        ]);
    }

}
