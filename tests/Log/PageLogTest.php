<?php

namespace Tests\Log;

use App\Models\Asosiasi;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class PageLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_log_tambah_page()
    {
        $this->seed();

        $this->as_superuser();

        $asosiasi = Asosiasi::factory()->create();

        $page = Page::create([
            'asosiasi_id'=>$asosiasi->id,
            'title'=>fake()->words(5,true),
            'published'=>false
        ]);

        $this->assertDatabaseHas('activity_log',[
            'subject_id'=>$page->id,
            'actor_id'=>Auth::user()->id
        ]);
    }
}