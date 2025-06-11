<?php

namespace Tests\Feature\Admin;

use App\Models\Asosiasi;
use App\Models\Menu;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ManageMenuTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp():void
    {
        parent::setUp();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);
    }

    public function test_admin_bisa_tambah_menu()
    {
        $asosiasi = Asosiasi::factory()->create();

        $user = Auth::user();

        $asosiasi->admin()->attach($user->id);

        $data = [
            'title'=>'hello world',
            'link'=>'https://wesite.com'
        ];

        $this->postJson(route('admin.menu-asosiasi.store',$asosiasi),$data)->assertCreated();

        $this->assertDatabaseHas('menu',$data);

    }

    public function test_admin_bisa_update_menu()
    {

        $asosiasi = Asosiasi::factory()->create();

        $user = Auth::user();

        $asosiasi->admin()->attach($user->id);

        $menu = Menu::create([
            'title'=>'Home',
            'link'=>'https://website.com',
            'asosiasi_id'=>$asosiasi->id
        ]);

        $data = [
            'title'=>'Beranda',
            'link'=>'https://beranda',
            'sort_order'=>10
        ];

        $this->putJson(route('admin.menu-asosiasi.update',[$asosiasi,$menu]),$data)->assertNoContent();

        $this->assertDatabaseHas('menu',$data);
    }

    public function test_admin_bisa_delete_menu()
    {
        $asosiasi = Asosiasi::factory()->create();

        $user = Auth::user();

        $asosiasi->admin()->attach($user->id);

        $menu = Menu::create([
            'title'=>'Berita',
            'link'=>'https://berita',
            'asosiasi_id'=>$asosiasi->id
        ]);

        Menu::create([
            'title'=>'Seminar',
            'link'=>'https://seminar',
            'parent_id'=>$menu->id,
            'asosiasi_id'=>$asosiasi->id
        ]);

        $this->deleteJson(route('admin.menu-asosiasi.destroy',[$asosiasi,$menu]))->assertNoContent();

        $this->assertDatabaseEmpty('menu');
    }
}
