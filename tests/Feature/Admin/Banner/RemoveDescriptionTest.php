<?php

namespace Tests\Feature\Admin\Banner;

use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RemoveDescriptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_remove_description()
    {
        $this->seed();

        $asosiasi = Asosiasi::factory()->create();

        $admin = User::factory()->roleAdmin()->create();

        $asosiasi->admin()->attach($admin->id);

        $this->actingAs($admin);

        $banner = $asosiasi->banner()->create([
            'image'=>'default',
            'link'=>'default',
            'url'=>'default',
            'url_text'=>'default'
        ]);

        $this->getJson(route('admin.banner-asosiasi-reset',[$banner]))->assertNoContent();

        $this->assertNull($banner->refresh()->caption);
        $this->assertNull($banner->refresh()->url);
        $this->assertNull($banner->refresh()->url_text);

    }
}
