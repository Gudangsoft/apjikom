<?php

namespace Tests\Feature\Super;

use App\Facades\Action;
use App\Models\Account;
use App\Models\ActionPermission;
use App\Models\GroupPermission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery\MockInterface;
use Tests\TestCase;
use Illuminate\Support\Str;

class ManagePermissionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        User::factory()->super()->create();
    }

    protected function generateData(){

        $this->mock('action',function(MockInterface $mock){

            $mock->shouldReceive('list')->andReturn(['a','c']);

        });

        $this->as_superuser();
    }

    public function test_membuat_permission_byRole_dari_endpoint()
    {

        $this->generateData();

        $jsonData = json_encode(['a',['b'=>'f'],'c']);

        $data = [
            'value'=>$jsonData
        ];

        $groupRole = (New GroupPermission())->typePermission('role');

        $adminRole = (new Role())->typeRole('administrator')->getId();

        /** permission byRole */

        $this->postJson(route('super.permission-role',[$groupRole,$adminRole]),$data)->assertCreated();

        $this->assertDatabaseHas('action_permission',['value'=>json_encode(['a','c'])]);

        /** json empty array */

        $emptyArray = [
            'value'=>json_encode([])
        ];

        $this->postJson(route('super.permission-role',[$groupRole,$adminRole]),$emptyArray)->assertStatus(422);

        /** Invalid role */

        $acak = Str::ulid();

        $this->postJson(route('super.permission-role',[$groupRole,$acak]),$data)->assertNotFound();

    }

    public function test_membuat_permission_byRole_yang_sudah_ada()
    {
        $this->generateData();

        $groupRole= (New GroupPermission())->typePermission('role');

        $adminRole = (new Role())->typeRole('administrator')->getId();

        /** buat baru */

        $data = [
            'value'=>json_encode(['a'])
        ];

        $this->postJson(route('super.permission-role',[$groupRole,$adminRole]),$data)->assertCreated();

        $this->assertDatabaseHas('action_permission',['value'=>$data]);

        /** Timpa */

        $newData = [
            'value'=>json_encode(['c'])
        ];

        $this->postJson(route('super.permission-role',[$groupRole,$adminRole]),$newData)->assertCreated();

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

        $this->postJson(route('super.permission-user',[$groupRole,$adminRole->id]),$data)->assertCreated();

        /** restrict byUser */
        
        $this->postJson(route('super.permission-restrict-user',[$groupRole,$adminRole->id]),$data)->assertCreated();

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

        $adminRole = (new Role())->typeRole('administrator')->getId();

        /** permission byRole */

        $this->postJson(route('super.permission-role',[$groupRole,$adminRole]),$data)->assertCreated();

        $this->assertDatabaseHas('action_permission',['value'=>json_encode(['a','c'])]);

        $permission= ActionPermission::first();

        /** Delete permission */

        $this->deleteJson(route('super.permission.destroy',[Str::ulid()]))->assertStatus(404);

        $this->deleteJson(route('super.permission.destroy',[$permission->id]))->assertStatus(204);
    }

    public function test_cek_konfigurasi_permission()
    {
        $this->generateData();

        $groupRole = (New GroupPermission())->typePermission('role')->id;

        $adminRole = (new Role())->typeRole('administrator')->getId();

        $data = ['a'];

        $this->postJson(route('super.permission-role',[$groupRole,$adminRole]),['value'=>json_encode($data)])->assertCreated();

        $this->assertDatabaseHas('action_permission',['value'=>json_encode($data)]);

        /** Not valid ULID */

        $this->getJson(route('super.permission.show',['remonded','121212']))->assertNotFound();

        /** Valid ULID but not exists */

        $this->getJson(route('super.permission.show',[Str::ulid(),Str::ulid()]))->assertNoContent();

        $this->getJson(route('super.permission.show',[$groupRole,$adminRole]))->assertOk();

    }

    public function test_list_permission_yang_tersedia()
    {
        $this->generateData();

        $availableList = Action::list();

        $this->getJson(route('super.permission-actions'))->assertJson(["data"=>$availableList]);
    }

    public function test_membuat_permission_byUser_dari_endpoint()
    {
        $this->generateData();

        $admin = User::factory()->roleAdmin()->create();

        $account = Account::factory()->create();

        $group = (new GroupPermission())->groupPermissionId('user');

        $data = [
            'value'=>json_encode(['a'])
        ];

        /** Buat berdasarkan user admin */
        
        $this->postJson(route('super.permission-user',[$group,$admin->id]),$data)->assertCreated();
        
        /** Buat berdasarkan user peserta */

        $this->postJson(route('super.permission-account',[$group,$account->id]),$data)->assertCreated();

        /** Kebalik dari user admin tapi pake peserta */

        $this->postJson(route('super.permission-user',[$group,$account->id]),$data)->assertNotFound();
        
    }

    public function test_membuat_restrict_byUser_dari_endpoint()
    {
        $this->generateData();

        $admin = User::factory()->roleAdmin()->create();

        $account = Account::factory()->create();

        $group = (new GroupPermission())->groupPermissionId('user');

        $data = [
            'value'=>json_encode(['a'])
        ];

        /** Buat berdasarkan user admin */

        $this->postJson(route('super.permission-restrict-user',[$group,$admin->id]),$data)->assertCreated();

        /** Buat berdasarkan user peserta */

        $this->postJson(route('super.permission-restrict-account',[$group,$account->id]),$data)->assertCreated();

        $this->assertCount(2,(new ActionPermission)->restrictPermission()->get());

    }

    public function test_filter_list_action_permission()
    {
        $this->generateData();

        $roleGroup = (new GroupPermission())->typePermission('role');

        $userGroup = (new GroupPermission())->typePermission('user');
        
        $adminRole = User::factory()->roleAdmin()->create();

        /** @var \App\Contracts\ActionablePermission $accountRole */
        $accountRole = Account::factory()->create();

        $permission =new ActionPermission();

        $data = json_encode(['a']);

        $permission->createPermission($roleGroup,$adminRole,$data);

        $permission->createPermission($userGroup,$adminRole,$data);

        $permission->createPermission($userGroup,$adminRole,$data,false);

        $permission->createPermission($userGroup,$accountRole,$data);

        $permission->createPermission($userGroup,$accountRole,$data,false);

        $this->getJson(route('super.permissions.index'))->assertJsonCount(5,'data.data');

        $this->getJson(route('super.permissions.index').'?action=')->assertJsonCount(5,'data.data');

        $this->getJson(route('super.permissions.index').'?action=roles')->assertJsonCount(1,'data.data');

        $this->getJson(route('super.permissions.index').'?action=users')->assertJsonCount(2,'data.data');

        $this->getJson(route('super.permissions.index').'?action=restrict')->assertJsonCount(2,'data.data'); 
    }

    public function test_superuser_list_data_role()
    {
        $this->as_superuser();

        $this->getJson(route('super.roles.index'))->assertJsonCount(2,'data');
    }

    public function test_superuser_list_data_group_permission()
    {
        $this->as_superuser();

        $this->getJson(route('super.groups.index'))->assertJsonCount(2,'data');
    }

    public function test_superuser_bisa_list_akun_untuk_permission()
    {
        $this->as_superuser();

        Account::factory(5)->create();

        $this->getJson(route('super.accounts.index'))->assertJsonCount(5,'data');
    }
}
