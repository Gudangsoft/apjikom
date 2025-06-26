<?php

namespace Tests\Log;

use App\Models\Asosiasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * ADA LOG FILE
 */

class AsosiasiLogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $this->as_superuser();
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        
        Storage::disk('logs')->deleteDirectory('.');
    }

    public function test_log_tambah_asosiasi()
    {
        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $disk = Storage::disk('logs');

        Config::set('settings.activity_log',true);

        $asosiasi = Asosiasi::factory(2)->withTipe()->raw();

        $form1 = Arr::only($asosiasi[0],['nama','pemilik','kontak','tipe_asosiasi_id']);
                
        $form2 = Arr::only($asosiasi[1],['nama','pemilik','kontak','tipe_asosiasi_id']);
                
        $response1 =$this->postJson(route('super.asosiasi.store'),$form1);
        
        $response2 = $this->postJson(route('super.asosiasi.store'),$form2);
        
        $disk->assertExists('asosiasi/'.$response1['message']['id']);

        $disk->assertExists('asosiasi/'.$response2['message']['id']);

        $this->assertDatabaseHas('activity_log',['subject_id'=>$response1['message']['id']]);

        $this->assertDatabaseHas('activity_log',['subject_id'=>$response2['message']['id']]);
    }

}
