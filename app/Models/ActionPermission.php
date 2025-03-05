<?php

namespace App\Models;

use App\Utils\ActionablePermission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;

class ActionPermission extends Model
{
    protected $table='action_permission';

    protected $guarded = [];

    public function createPermission(GroupPermission $group,ActionablePermission $type,string $permission)
    {

        try{
            
            return ActionPermission::create([
                'group_permission_id'=>$group->id,
                'permission_type'=>$type->getId(),
                'value'=>$permission
            ]);
            
        }catch(UniqueConstraintViolationException $e){
            return null;
        }
 
    }


}
