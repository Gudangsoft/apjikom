<?php

namespace Tests\Log;

use App\Models\Article;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ArticleLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_log_tambah_artikel()
    {
        $this->seed();

        $this->as_superuser();

        $article = Article::factory()->create();

        $this->assertDatabaseHas('activity_log',[
            'subject_id'=>$article->id,
            'actor_id'=>Auth::user()->id
        ]);
    }

    public function test_log_update_artikel()
    {
        $this->seed();

        $this->as_superuser();

        $article = Article::factory()->create();

        $article->update([
            'title'=>'default'
        ]);

        $this->assertDatabaseHas('activity_log',[
            'subject_id'=>$article->id,
            'actor_id'=>Auth::user()->id,
            'action'=>'updated'
        ]);
    }
}