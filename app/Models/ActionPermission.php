<?php

namespace App\Models;

use App\Utils\ActionablePermission;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\UniqueConstraintViolationException;
use ReflectionClass;

class ActionPermission extends Model
{
    protected $table='action_permission';

    protected $guarded = [];

    public function createPermission(GroupPermission $group,ActionablePermission $type,string $permission)
    {
        $ref = new ReflectionClass($type);

        if($group->name == strtolower($ref->getShortName()))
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


}
