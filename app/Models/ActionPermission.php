<?php

namespace App\Models;

use App\Utils\ActionablePermission;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class ActionPermission extends Model
{
    use HasUlids;

    protected $table='action_permission';

    protected $guarded = [];

    protected $hidden = ['id','created_at','updated_at'];

    public function createPermission(
        GroupPermission $group,
        ActionablePermission $type,
        string $permission,
        bool $grant =true
    ) : ActionPermission 
    {

        return ActionPermission::updateOrCreate(
            [
                'group_permission_id'=>$group->id,
                'permission_type'=>$type->getId(),
                'grant'=>$grant
            ],
            ['value'=>$permission]
        );

    }

    public function restrictUser()
    {
        return $this->where('grant',false);
    }


}
