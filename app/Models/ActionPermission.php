<?php

namespace App\Models;

use App\Contracts\ActionablePermission;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ActionPermission extends Model
{
    use HasUlids;

    protected $table='action_permission';

    protected $guarded = [];

    protected $hidden = ['id','created_at','updated_at'];

    /** Function */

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

    /** Relationship */

    public function group():BelongsTo
    {
        return $this->belongsTo(GroupPermission::class,'group_permission_id');
    }

    public function permissionUser():BelongsTo
    {
        return $this->belongsTo(User::class,'permission_type');
    }

    public function permissionRole():BelongsTo
    {
        return $this->belongsTo(Role::class,'permission_type');
    }
    
    public function permissionAccount():BelongsTo
    {
        return $this->belongsTo(Account::class,'permission_type');
    }

    /** Scope Query */

    public function scopeRolePermission($query)
    {
        $groupId = (new GroupPermission())->groupPermissionId('role');

        return $query->where('group_permission_id',$groupId);
    }

    public function scopeUserPermission($query)
    {
        $groupId = (new GroupPermission())->groupPermissionId('user');

        return $query->where('grant',true)
                ->where('group_permission_id',$groupId);
    }

    public function scopeRestrictPermission($query)
    {
        $groupId = (new GroupPermission())->groupPermissionId('user');

        return $query->where('grant',false)
                ->where('group_permission_id',$groupId);
        
    }

}
