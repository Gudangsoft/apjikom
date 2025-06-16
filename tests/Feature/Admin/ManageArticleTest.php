<?php

namespace Tests\Feature\Admin;

use App\Models\Article;
use App\Models\ArticleCategory;
use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ManageArticleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp():void
    {
        parent::setUp();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);
    }

    public function test_admin_upload_thumbnail()
    {
        Storage::fake('assets');

        $asosiasi = Asosiasi::factory()->create();

        $user = Auth::user();

        $asosiasi->admin()->attach($user->id);

        $article = Article::factory()->withAuthor($user)->create([
            'asosiasi_id'=>$asosiasi->id
        ]);

        $data = [
            'image'=>UploadedFile::fake()->image('thumbnail.jpg',1900,1200)
        ];

        $this->postJson(route('admin.article-upload-thumbnail',[$article]),$data)->assertStatus(202);

    }

    public function test_admin_tambah_artikel()
    {
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $data = [
            'title'=>'Pentingnya seminar untuk organisasi'
        ];

        $response = $this->postJson(route('admin.article-asosiasi.store',$asosiasi),$data);

        $response->assertStatus(202);
        
        $this->postJson(route('admin.article-asosiasi.store',$asosiasi),$data)->assertSee(Str::slug($data['title'].'-1'));

        $this->assertCount(2,Auth::user()->article);

    }

    public function test_admin_bukan_authornya_gak_bisa_update_artikel()
    {
        $article = Article::factory()->create();

        $data = [
            'title'=>$article->title,
            'deskripsi'=>'update deskripsi'
        ];

        $this->putJson(route('admin.article-asosiasi.update',$article),$data)->assertStatus(401);
    }

    public function test_admin_update_artikel()
    {
        $asosiasi = Asosiasi::factory()->create();

        /** @var App\Models\User $user */
        $user = Auth::user();

        $asosiasi->admin()->attach($user->id);

        $article = Article::factory()->withAuthor($user)->create([
            'asosiasi_id'=>$asosiasi->id
        ]);

        $data = [
            'title'=>$article->title,
            'deskripsi'=>'update deskripsi'
        ];

        $this->putJson(route('admin.article-asosiasi.update',[$article]),$data)->assertNoContent();
    }

    public function test_admin_update_publish()
    {
        $asosiasi = Asosiasi::factory()->create();

        /** @var App\Models\User $user */
        $user = Auth::user();

        $asosiasi->admin()->attach($user->id);

        $article = Article::factory()->withAuthor($user)->create([
            'asosiasi_id'=>$asosiasi->id
        ]);

        $data = [
            'title'=>$article->title,
            'deskripsi'=>'update deskripsi',
            'published'=>3
        ];

        $this->putJson(route('admin.article-asosiasi.update',[$article]),$data)->assertNoContent();

        $this->assertNotNull($article->refresh()->published_at);
    }

    public function test_admin_update_category()
    {
        $asosiasi = Asosiasi::factory()->create();

        /** @var App\Models\User $user */
        $user = Auth::user();

        $asosiasi->admin()->attach($user->id);

        $article = Article::factory()->withAuthor($user)->create([
            'asosiasi_id'=>$asosiasi->id
        ]);

        $category = ArticleCategory::create([
            'asosiasi_id'=>$asosiasi->id,
            'name'=>'agenda'
        ]);

        $data = [
            'title'=>$article->title,
            'deskripsi'=>'update deskripsi',
            'category_id'=>$category->id
        ];

        $this->putJson(route('admin.article-asosiasi.update',[$article]),$data)->assertNoContent();

        $this->assertNotNull($article->refresh()->category_id);
    }
}
