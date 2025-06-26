<?php

namespace Tests\Log;

use App\Models\Asosiasi;
use App\Models\WebBanner;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class WebBannerLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_banner()
    {
        $this->seed();

        $this->as_superuser();

        $asosiasi = Asosiasi::factory()->create();

        $webBanner = WebBanner::create([
            'asosiasi_id'=>$asosiasi->id,
            'image'=>'default',
            'link'=>'default'
        ]);

        $this->assertDatabaseHas('activity_log',[
            'subject_id'=>$webBanner->id,
            'action'=>'created',
            'actor_id'=>Auth::user()->id
        ]);
    }

    public function test_update_banner()
    {
        $this->seed();

        $this->as_superuser();

        $asosiasi = Asosiasi::factory()->create();

        $webBanner = WebBanner::create([
            'asosiasi_id'=>$asosiasi->id,
            'image'=>'default',
            'link'=>'default'
        ]);

        $webBanner->update([
            'caption'=>'default'
        ]);

        $this->assertCount(2,$webBanner->log);

        $this->assertDatabaseHas('activity_log',[
            'subject_id'=>$webBanner->id,
            'action'=>'updated',
            'actor_id'=>Auth::user()->id
        ]);
    }

    public function test_delete_banner()
    {
        $this->seed();

        $this->as_superuser();

        $asosiasi = Asosiasi::factory()->create();

        $webBanner = WebBanner::create([
            'asosiasi_id'=>$asosiasi->id,
            'image'=>'default',
            'link'=>'default'
        ]);

        $webBanner->delete();

        $this->assertCount(2,$webBanner->log);

        $this->assertDatabaseHas('activity_log',[
            'subject_id'=>$webBanner->id,
            'action'=>'deleted',
            'actor_id'=>Auth::user()->id
        ]);

        $this->assertModelMissing($webBanner->refresh());
    }
}