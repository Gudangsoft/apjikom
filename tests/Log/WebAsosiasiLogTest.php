<?php

namespace Tests\Log;

use App\Models\Asosiasi;
use App\Models\WebAsosiasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class WebAsosiasiLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_tambah_konfigurasi()
    {
        $this->seed();

        $this->as_superuser();

        $asosiasi = Asosiasi::factory()->create();

        $webAsosiasi = WebAsosiasi::create([
            'asosiasi_id'=>$asosiasi->id
        ]);

        $this->assertDatabaseHas('activity_log',[
            'subject_id'=>$webAsosiasi->id,
            'action'=>'created',
            'actor_id'=>Auth::user()->id
        ]);
    }

    public function test_update_konfigurasi()
    {
        $this->seed();

        $this->as_superuser();

        $asosiasi = Asosiasi::factory()->create();

        $webAsosiasi = WebAsosiasi::create([
            'asosiasi_id'=>$asosiasi->id
        ]);

        $webAsosiasi->update([
            'address'=>fake()->address()
        ]);

        $this->assertCount(2,$webAsosiasi->log);

        $this->assertDatabaseHas('activity_log',[
            'action'=>'updated',
            'subject_id'=>$webAsosiasi->id,
            'actor_id'=>Auth::user()->id
        ]);
    }
}