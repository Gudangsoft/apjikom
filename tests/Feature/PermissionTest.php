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
        
        $roleAdmin = (new Role())->typeRole('admin');

        $adminOne = User::create([
            'name'=>'admin one',
            'username'=>'adminone',
            'password'=>'adad'
        ]);

        /** membuat permission by role */

        $this->assertInstanceOf(ActionPermission::class,$permission->createPermission($byRole,$roleAdmin,'admin'));

        $this->assertDatabaseCount('action_permission',1);

        /** membuat permission by user */

        $this->assertInstanceOf(ActionPermission::class,$permission->createPermission($byUser,$adminOne,'banned admin'));

        $this->assertDatabaseCount('action_permission',2);

    }

    protected function generateData(){

        $this->mock('action',function(MockInterface $mock){

            $mock->shouldReceive('list')->andReturn(['a','c']);

        });

        $this->artisan('app:startup');

        $this->as_superuser();
    }

    public function test_membuat_permission_dari_endpoint()
    {

        $this->generateData();

        $jsonData = json_encode(['a',['b'=>'f'],'c']);

        $data = [
            'value'=>$jsonData
        ];

        $groupRole = (New GroupPermission())->typePermission('role');

        $adminRole = (new Role())->typeRole('admin')->getId();

        $this->postJson(route('super.{role}.store',[$groupRole,$adminRole]),$data)->assertCreated();

        // $this->assertDatabaseHas('action_permission',['value'=>json_encode(['a','c'])]);

        /** json empty array */

        $emptyArray = [
            'value'=>json_encode([])
        ];

        // $this->postJson(route('super.{role}.store',[$groupRole,$adminRole]),$emptyArray)->assertStatus(422);

        /** salah group */

        $adminOne = User::create([
            'name'=>'admin one',
            'username'=>'adminone',
            'password'=>'adad'
        ]);

        // $this->postJson(route('super.{role}.store',[$groupRole,$adminOne]),$data)->assertStatus(404);

    }

    public function test_membuat_permission_yang_sudah_ada()
    {
        $this->generateData();

        $groupRole= (New GroupPermission())->typePermission('role');

        $adminRole = (new Role())->typeRole('admin')->getId();

        $data = [
            'value'=>json_encode(['a'])
        ];

        $this->postJson(route('super.{role}.store',[$groupRole,$adminRole]),$data)->assertCreated();

        $this->postJson(route('super.{role}.store',[$groupRole,$adminRole]),$data)->assertStatus(422);

        $this->assertDatabaseCount('action_permission',1);
    }
}
