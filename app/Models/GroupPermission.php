<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GroupPermission extends Model
{
    protected $table = 'group_permissions';

    public function groupPermissionId($group)
    {
        return $this->where(['name'=>$group])->first()->id ?? null;
    }

    public function typePermission($group)
    {
        return $this->where(['name'=>$group])->first() ?? null;
    }
}
