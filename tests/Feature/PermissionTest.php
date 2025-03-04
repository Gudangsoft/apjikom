<?php

namespace Tests\Feature;

use App\Models\ActionPermission;
use App\Models\GroupPermission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery\MockInterface;
use Tests\TestCase;

class PermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_cari_group_permission_berdasarkan_nama()
    {
        $this->artisan('app:startup');

        $this->assertDatabaseHas('group_permissions',['name'=>'user']);

        $group = new GroupPermission();

        $find = $group->groupPermissionId('user');

        $this->assertNotNull($find);
    }

    public function test_membuat_permission_berdasarkan_group_permission()
    {
        $this->artisan('app:startup');

        $permission = new ActionPermission();

        $groupPermission = new GroupPermission(); 

        $byRole = $groupPermission->where(['name'=>'role'])->first();

        $byUser = $groupPermission->where(['name'=>'user'])->first();
        
        $roleAdmin = Role::find(2);

        $adminOne = User::create([
            'name'=>'admin one',
            'username'=>'adminone',
            'password'=>'adad'
        ]);

        /** membuat permission by role */

        $this->assertInstanceOf(ActionPermission::class,$permission->createPermission($byRole,$roleAdmin,'admin'));

        $this->assertDatabaseCount('action_permission',1);

        /** Salah Group */

        $this->assertNull($permission->createPermission($byRole,$adminOne,'people'));

        $this->assertDatabaseCount('action_permission',1);

        /** Kesalahan membuat dari data yang sudah ada, contoh role admin yang sudah dibuat */

        $this->assertNull($permission->createPermission($byRole,$roleAdmin,'admin'));

        $this->assertDatabaseCount('action_permission',1);

        /** membuat permission by user */

        $this->assertInstanceOf(ActionPermission::class,$permission->createPermission($byUser,$adminOne,'banned admin'));

        $this->assertDatabaseCount('action_permission',2);

    }

    public function test_deteksi_group_permission_dari_user_atau_role(){
        
    }

    public function test_membuat_permission_dari_endpoint()
    {

        $this->mock('action',function(MockInterface $mock){

            $mock->shouldReceive('list')->andReturn(['a','c']);

        });

        $this->artisan('app:startup');

        $this->as_superuser();

        $jsonData = json_encode(['a',['b'=>'f'],'c']);

        $data = [
            'group'=>1,
            'type'=>1,
            'value'=>$jsonData

        ];

        $this->markTestIncomplete();

        $this->postJson(route('super.permission.store'),$data)->assertOk();
    }
}
