<?php

namespace Tests\Feature\Admin;

use App\Models\ActivityRecord;
use App\Models\Asosiasi;
use App\Models\Page;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Tests\TestCase;

class ManagePageTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp():void
    {
        parent::setUp();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);
    }

    public function test_admin_tambah_halaman()
    {
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $data = [
            'title'=>'Struktur organisasi'
        ];

        $response = $this->postJson(route('admin.page-asosiasi.store',$asosiasi),$data);

        $response->assertStatus(202);
        
        $this->postJson(route('admin.page-asosiasi.store',$asosiasi),$data)->assertSee('struktur-organisasi-1');
    }

    public function test_admin_update_status_halaman()
    {
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $page = Page::create([
            'asosiasi_id'=>$asosiasi->id,
            'title'=>'Struktur organisasi',
        ]);

        $this->assertFalse((bool)$page->refresh()->published);

        $data =[
            'title'=>$page->title,
            'published'=>true
        ];

        $this->putJson(route('admin.page-asosiasi.update',[$asosiasi,$page]),$data)->assertNoContent();

        $this->assertTrue((bool)$page->refresh()->published);
    }

    public function test_admin_update_halaman()
    {
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $page = Page::create([
            'asosiasi_id'=>$asosiasi->id,
             'title'=>'Struktur organisasi',
        ]);

        $data = [
            'title'=>'Struktur organisasi',
            'deskripsi'=>'update deskripsi'
        ];

        $this->putJson(route('admin.page-asosiasi.update',[$asosiasi,$page]),$data)->assertStatus(204);

    }
}
