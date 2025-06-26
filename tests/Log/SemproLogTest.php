<?php

namespace Tests\Log;

use App\Models\Asosiasi;
use App\Models\Sempro;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class SemproLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_log_tambah_sempro()
    {
        $this->seed();

        $this->as_superuser();

        $sempro = Sempro::factory()->create();

        $this->assertDatabaseHas('activity_log',['subject_id'=>$sempro->id,'actor_id'=>Auth::user()->id]);
    }

    public function test_log_update_sempro()
    {
        $this->seed();

        $this->as_superuser();

        $sempro = Sempro::factory()->create();

        $sempro->update([
            'tgl_buka'=>now()->format('d-m-Y')
        ]);

        $this->assertDatabaseHas('activity_log',[
                    'subject_id'=>$sempro->id,
                    'action'=>'updated',
                    'actor_id'=>Auth::user()->id]
                );
    }
}