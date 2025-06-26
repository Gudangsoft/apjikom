<?php

namespace Tests\Log;

use App\Models\ActivityRecord;
use App\Models\ArticleCategory;
use App\Models\Asosiasi;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ArticleCategoryLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_add_article()
    {
        $this->seed();

        $this->as_superuser();

        $asosiasi = Asosiasi::factory()->create();

        $articleCategory = ArticleCategory::create([
            'asosiasi_id'=>$asosiasi->id,
            'name'=>fake()->word()
        ]);

        $this->assertDatabaseHas('activity_log',[
            'subject_id'=>$articleCategory->id,
            'actor_id'=>Auth::user()->id,
            'action'=>'created'
        ]);
    }

    public function test_update_article_category()
    {
        $this->seed();

        $this->as_superuser();

        $asosiasi = Asosiasi::factory()->create();

        $articleCategory = ArticleCategory::create([
            'asosiasi_id'=>$asosiasi->id,
            'name'=>fake()->word()
        ]);

        $articleCategory->update([
            'name'=>'default'
        ]);

        $this->assertCount(2,$articleCategory->log);

        $this->assertDatabaseHas('activity_log',[
            'subject_id'=>$articleCategory->id,
            'action'=>'updated',
            'actor_id'=>Auth::user()->id
        ]);
    }

    public function test_delete_article_category()
    {
        $this->seed();

        $this->as_superuser();

        $asosiasi = Asosiasi::factory()->create();

        $articleCategory = ArticleCategory::create([
            'asosiasi_id'=>$asosiasi->id,
            'name'=>fake()->word()
        ]);

        $articleCategory->delete();

        $this->assertCount(2,$articleCategory->log);

        $this->assertModelMissing($articleCategory);
    }
}