<?php

namespace Tests\Feature;

use App\Facades\Action;
use App\Models\ActionPermission;
use App\Models\GroupPermission;
use App\Models\Peserta;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Str;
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

        $byRole = $groupPermission->typePermission('role');

        $byUser = $groupPermission->typePermission('user');

        $byRestrict = $groupPermission->typePermission('user');
        
        $roleAdmin = (new Role())->typeRole('admin');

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

    protected function generateData(){

        $this->mock('action',function(MockInterface $mock){

            $mock->shouldReceive('list')->andReturn(['a','c']);

        });

        $this->artisan('app:startup');

        $this->as_superuser();
    }

    public function test_filter_list_action_permission()
    {
        $this->generateData();

        $roleGroup = (new GroupPermission())->typePermission('role');

        $userGroup = (new GroupPermission())->typePermission('user');
        
        $adminRole = User::factory()->roleAdmin()->create();

        $pesertaRole = Peserta::factory()->rolePeserta()->create();

        $permission =new ActionPermission();

        $data = json_encode(['a']);

        $permission->createPermission($roleGroup,$adminRole,$data);

        $permission->createPermission($userGroup,$adminRole,$data);

        $permission->createPermission($userGroup,$adminRole,$data,false);

        $permission->createPermission($userGroup,$pesertaRole,$data);

        $permission->createPermission($userGroup,$pesertaRole,$data,false);

        $this->getJson(route('super.permission.all'))->assertJsonCount(5,'data.data');

        $this->getJson(route('super.permission.all').'?action=')->assertJsonCount(5,'data.data');

        $this->getJson(route('super.permission.all').'?action=roles')->assertJsonCount(1,'data.data');

        $this->getJson(route('super.permission.all').'?action=users')->assertJsonCount(2,'data.data');

        $this->getJson(route('super.permission.all').'?action=restrict')->assertJsonCount(2,'data.data');
    }

    public function test_membuat_restrict_byUser_dari_endpoint()
    {
        $this->generateData();

        $admin = User::factory()->roleAdmin()->create();

        $peserta = Peserta::factory()->rolePeserta()->create();

        $group = (new GroupPermission())->groupPermissionId('user');

        $data = [
            'value'=>json_encode(['a'])
        ];

        /** Buat berdasarkan user admin */

        $this->postJson(route('super.restrict.user',[$group,$admin->id]),$data)->assertCreated();

        /** Buat berdasarkan user peserta */

        $this->postJson(route('super.restrict.peserta',[$group,$peserta->id]),$data)->assertCreated();

        $this->assertCount(2,(new ActionPermission)->restrictPermission()->get());

    }

    public function test_membuat_permission_byUser_dari_endpoint()
    {
        $this->generateData();

        $admin = User::factory()->roleAdmin()->create();

        $peserta = Peserta::factory()->rolePeserta()->create();

        $group = (new GroupPermission())->groupPermissionId('user');

        $data = [
            'value'=>json_encode(['a'])
        ];

        /** Buat berdasarkan user admin */
        
        $this->postJson(route('super.permission.user',[$group,$admin->id]),$data)->assertCreated();
        
        /** Buat berdasarkan user peserta */

        $this->postJson(route('super.permission.peserta',[$group,$peserta->id]),$data)->assertCreated();

        /** Kebalik dari user admin tapi pake peserta */

        $this->postJson(route('super.permission.user',[$group,$peserta->id]),$data)->assertNotFound();

        
    }

    public function test_list_permission_yang_tersedia()
    {
        $this->generateData();

        $availableList = Action::list();

        $this->getJson(route('super.permission.index'))->assertJson(["data"=>$availableList]);
    }

    public function test_cek_konfigurasi_permission()
    {
        $this->generateData();

        $groupRole = (New GroupPermission())->typePermission('role')->id;

        $adminRole = (new Role())->typeRole('admin')->getId();

        $data = ['a'];

        $this->postJson(route('super.{role}.store',[$groupRole,$adminRole]),['value'=>json_encode($data)])->assertCreated();

        $this->assertDatabaseHas('action_permission',['value'=>json_encode($data)]);

        /** Not valid ULID */

        $this->getJson(route('super.permission.show',['remonded','121212']))->assertNotFound();

        /** Valid ULID but not exists */

        $this->getJson(route('super.permission.show',[Str::ulid(),Str::ulid()]))->assertNoContent();

        $this->getJson(route('super.permission.show',[$groupRole,$adminRole]))->assertOk();

    }

    public function test_membuat_permission_byRole_dari_endpoint()
    {

        $this->generateData();

        $jsonData = json_encode(['a',['b'=>'f'],'c']);

        $data = [
            'value'=>$jsonData
        ];

        $groupRole = (New GroupPermission())->typePermission('role');

        $adminRole = (new Role())->typeRole('admin')->getId();

        /** permission byRole */

        $this->postJson(route('super.{role}.store',[$groupRole,$adminRole]),$data)->assertCreated();

        $this->assertDatabaseHas('action_permission',['value'=>json_encode(['a','c'])]);

        /** json empty array */

        $emptyArray = [
            'value'=>json_encode([])
        ];

        $this->postJson(route('super.{role}.store',[$groupRole,$adminRole]),$emptyArray)->assertStatus(422);

        /** Invalid role */

        $acak = Str::ulid();

        $this->postJson(route('super.{role}.store',[$groupRole,$acak]),$data)->assertNotFound();

    }

    public function test_membuat_permission_byRole_yang_sudah_ada()
    {
        $this->generateData();

        $groupRole= (New GroupPermission())->typePermission('role');

        $adminRole = (new Role())->typeRole('admin')->getId();

        /** buat baru */

        $data = [
            'value'=>json_encode(['a'])
        ];

        $this->postJson(route('super.{role}.store',[$groupRole,$adminRole]),$data)->assertCreated();

        $this->assertDatabaseHas('action_permission',['value'=>$data]);

        /** Timpa */

        $newData = [
            'value'=>json_encode(['c'])
        ];

        $this->postJson(route('super.{role}.store',[$groupRole,$adminRole]),$newData)->assertCreated();

        $this->assertDatabaseHas('action_permission',['value'=>$newData]);

        $this->assertDatabaseCount('action_permission',1);
    }

    public function test_bug_restrict_saat_sudah_ada_permission_user()
    {
        $this->generateData();

        $groupRole = (new GroupPermission())->groupPermissionId('user');

        $adminRole = User::factory()->roleAdmin()->create();

        $data = [
            'value'=>json_encode(['a'])
        ];

        /** buat byUser */

        $this->postJson(route('super.permission.user',[$groupRole,$adminRole->id]),$data)->assertCreated();

        /** restrict byUser */
        
        $this->postJson(route('super.restrict.user',[$groupRole,$adminRole->id]),$data)->assertCreated();

        $this->assertDatabaseCount('action_permission',2);
    }

    public function test_reset_permission()
    {
        $this->generateData();

        $jsonData = json_encode(['a',['b'=>'f'],'c']);

        $data = [
            'value'=>$jsonData
        ];

        $groupRole = (New GroupPermission())->typePermission('role');

        $adminRole = (new Role())->typeRole('admin')->getId();

        /** permission byRole */

        $this->postJson(route('super.{role}.store',[$groupRole,$adminRole]),$data)->assertCreated();

        $this->assertDatabaseHas('action_permission',['value'=>json_encode(['a','c'])]);

        $permission= ActionPermission::first();

        /** Delete permission */

        $this->deleteJson(route('super.permission.destroy',[Str::ulid()]))->assertStatus(404);

        $this->deleteJson(route('super.permission.destroy',[$permission->id]))->assertStatus(204);
    }
}
