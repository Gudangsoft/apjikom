<?php

namespace Tests\Feature;

use App\Models\ActionPermission;
use App\Models\GroupPermission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_cari_group_permission_berdasarkan_nama()
    {
        $this->seed();

        $this->assertDatabaseHas('group_permissions',['name'=>'user']);

        $group = new GroupPermission();

        $find = $group->groupPermissionId('user');

        $this->assertNotNull($find);
    }


    public function test_membuat_permission_berdasarkan_group_permission()
    {
        $this->seed();

        $permission = new ActionPermission();

        $groupPermission = new GroupPermission(); 

        $byRole = $groupPermission->typePermission('role');

        $byUser = $groupPermission->typePermission('user');

        $byRestrict = $groupPermission->typePermission('user');
        
        $roleAdmin = (new Role())->typeRole('administrator');

        $adminOne = User::factory()->roleAdmin()->create([
            'name'=>'Administrator',
            'username'=>'admin'
        ]);

        /** membuat permission by role */

        $this->assertInstanceOf(ActionPermission::class,$permission->createPermission($byRole,$roleAdmin,'admin'));

        $this->assertDatabaseHas('action_permission',['value'=>'admin','group_permission_id'=>$groupPermission->groupPermissionId('role')]);

        /** membuat permission by user */

        $this->assertInstanceOf(ActionPermission::class,$permission->createPermission($byUser,$adminOne,'user'));

        $this->assertDatabaseHas('action_permission',['value'=>'user','group_permission_id'=>$groupPermission->groupPermissionId('user')]);

        /** membuat restrict by user */

        $this->assertInstanceOf(ActionPermission::class,$permission->createPermission($byRestrict,$roleAdmin,'banned',false));

        $this->assertDatabaseHas('action_permission',['grant'=>false]);

        $this->assertDatabaseCount('action_permission',3);

        /** Timpa konfigurasi lama */
        
        $this->assertInstanceOf(ActionPermission::class,$permission->createPermission($byRole,$roleAdmin,'new admin'));

        $this->assertInstanceOf(ActionPermission::class,$permission->createPermission($byUser,$adminOne,'new user'));

        $this->assertInstanceOf(ActionPermission::class,$permission->createPermission($byRestrict,$roleAdmin,'new banned',false));

        $this->assertDatabaseCount('action_permission',3);

        $this->assertCount(1,$permission->restrictPermission()->get());

    }
}
