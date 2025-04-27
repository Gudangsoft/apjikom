<?php

namespace Tests\Feature\Log;

use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AsosiasiLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);

    }

    protected function tearDown(): void
    {
        parent::tearDown();
        
        Storage::disk('logs')->deleteDirectory('.');
    }

    public function test_log_tambah_asosiasi()
    {
        Config::set('settings.activity_log',true);

        $asosiasi = Asosiasi::factory(2)->withTipe()->raw();

        $form1 = Arr::only($asosiasi[0],['nama','pemilik','kontak','tipe_asosiasi_id']);
        
        change_key($form1,'tipe_asosiasi_id','tipe_asosiasi');
        
        $form2 = Arr::only($asosiasi[1],['nama','pemilik','kontak','tipe_asosiasi_id']);
        
        change_key($form2,'tipe_asosiasi_id','tipe_asosiasi');
        
        $response1 =$this->postJson(route('admin.asosiasi.store'),$form1);
        
        $response2 = $this->postJson(route('admin.asosiasi.store'),$form2);
        
        Storage::disk('logs')->assertExists('asosiasi/'.$response1['message']['id']);

        Storage::disk('logs')->assertExists('asosiasi/'.$response2['message']['id']);

        $this->assertDatabaseHas('activity_log',['subject_id'=>$response1['message']['id']]);

        $this->assertDatabaseHas('activity_log',['subject_id'=>$response2['message']['id']]);

    }

}
