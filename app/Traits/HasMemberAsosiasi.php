<?php

namespace App\Traits;

use App\Enum\MemberStatus;
use Illuminate\Support\Carbon;

trait HasMemberAsosiasi{

    public function getMemberStatus(): MemberStatus
    {

        if (!$this->pivot?->joined_at || !$this->pivot?->validate_at) {
            return MemberStatus::PENDING;
        }
        
        $expired = $this->pivot?->valid_until && Carbon::now()->gt(Carbon::parse($this->pivot?->valid_until));

        if($expired && $this->pivot?->revalidate_at)
        {
            return MemberStatus::REVALIDATE;
        }

        if($expired)
        {
            return MemberStatus::EXPIRED;
        }
        
        return MemberStatus::ACTIVE;
    }

    public function pivotMemberAsosiasi(&$model)
    {
        $model->joined_at = $model->pivot->joined_at;
        $model->validate_at = $model->pivot->validate_at;
        $model->valid_until = $model->pivot->valid_until;
        $model->revalidate_at = $model->pivot->revalidate_at;
        
    }

}