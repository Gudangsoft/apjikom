<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class GroupPermission extends Model
{
    use HasUlids;

    protected $table = 'group_permissions';

    protected $fillable = ['name'];

    public function groupPermissionId($group)
    {
        return $this->where(['name'=>$group])->first()->id ?? null;
    }

    public function typePermission($group)
    {
        return $this->where(['name'=>$group])->first() ?? null;
    }
}
