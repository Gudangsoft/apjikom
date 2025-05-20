<?php

namespace Tests\Feature\Admin;

use App\Models\Account;
use App\Models\Asosiasi;
use App\Models\Sempro;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class ManageAsosiasiTest extends TestCase
{
    use RefreshDatabase;
    
    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $this->actingAs($admin);
    }

    public function test_admin_bisa_list_asosiasi()
    {
        Asosiasi::factory(20)->withTipe()->create();

        $this->getJson(route('admin.asosiasi.index'))->assertJsonCount(10,'data');

        $this->getJson(route('admin.asosiasi.index').'?per_page=20')->assertJsonCount(20,'data');

    }
}
