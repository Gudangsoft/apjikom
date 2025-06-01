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
        Carbon::setLocale('id');

        $model->joined_at = $model->pivot?->joined_at;
        $model->validate_at = $model->pivot?->validate_at;
        $model->valid_until = $model->pivot?->valid_until;
        $model->revalidate_at = $model->pivot?->revalidate_at;

        $validfor_label = null;
        $validate_label=null;
        $join_label=null;

        if($model->pivot?->validate_at && $model->pivot?->valid_until)
        {
            $start = Carbon::parse($model->pivot->validate_at)->translatedFormat('d F Y');
            $end = Carbon::parse($model->pivot->valid_until)->translatedFormat('d F Y');

            $validfor_label = $start.' - '.$end;

            $validate_label = $start;
        }

        if($model->pivot?->joined_at)
        {
            $join_label = Carbon::parse($model->pivot->joined_at)->translatedFormat('d F Y');
        }

        $model->validfor_label = $validfor_label;
        $model->validate_label = $validate_label;
        $model->join_label = $join_label;
        
    }

}