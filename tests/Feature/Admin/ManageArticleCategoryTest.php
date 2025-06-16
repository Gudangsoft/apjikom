<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class ManageArticleCategoryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp():void
    {
        parent::setUp();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);
    }

    public function test_admin_tambah_kategori_artikel()
    {
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $data = [
            'names'=>'kegiatan organisasi'
        ];

        $this->postJson(route('admin.article-category.store',$asosiasi),$data)->assertCreated();

        $this->postJson(route('admin.article-category.store',$asosiasi),$data)->assertCreated();

        $this->assertDatabaseCount('article_categories',1);
    }

    public function test_admin_update_kategori_artikel()
    {
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id); 
        
        $category = ArticleCategory::create([
            'name'=>'agenda',
            'asosiasi_id'=>$asosiasi->id
        ]);

        $data = [
            'names'=>'Agenda baru',
            'asosiasi_id'=>$asosiasi->id
        ];

        $this->putJson(route('admin.article-category.update',$category),$data)->assertNoContent();

        change_key($data,'names','name');

        $this->assertDatabaseHas('article_categories',$data);
    }

    public function test_admin_delete_kategori_artikel()
    {
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $category = ArticleCategory::create([
            'name'=>'agenda',
            'asosiasi_id'=>$asosiasi->id
        ]);

        $article = Article::factory()->withAuthor(Auth::user())->create([
            'asosiasi_id'=>$asosiasi->id,
            'category_id'=>$category->id
        ]);

        $this->assertEquals($article->category_id,$category->id);

        $this->deleteJson(route('admin.article-category.destroy',$category))->assertNoContent();

        $this->assertNull($article->refresh()->category_id);
    }
}
