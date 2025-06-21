<?php

namespace Tests\Feature\Admin;

use App\Models\Asosiasi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Tests\TestCase;

class WebAsosiasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp():void
    {
        parent::setUp();

        $this->seed();

        $admin=User::factory()->roleAdmin()->create();

        $this->actingAs($admin);
    }

    public function test_admin_reset_socmed()
    {
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);
        
        $asosiasi->web()->create([
            'asosiasi_id'=>$asosiasi->id,
            'socmed'=>'default'
        ]);

        $this->deleteJson(route('admin.web-asosiasi-socmed.destroy',[$asosiasi]))->assertNoContent();

        $this->assertNull($asosiasi->refresh()->web->socmed);
    }

    public function test_admin_set_socmed()
    {
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi->admin()->attach(Auth::user()->id);

        $data = [
            'socmed'=>[
                'facebook'=>fake()->url(),
            ]
            ];

        $this->putJson(route('admin.web-asosiasi-socmed.update',[$asosiasi]),$data)->assertNoContent();

        $this->assertDatabaseHas('web_asosiasi',['socmed'=>json_encode($data)]);

    }

    public function test_admin_set_profile()
    {
        $asosiasi = Asosiasi::factory()->create();
        
        $asosiasi->admin()->attach(Auth::user()->id);

        $data =[
            'address'=>fake()->address(),
            'email_asosiasi'=>fake()->email(),
            'maps'=>'default',
            'work_hour'=>'default'
        ];

        $this->putJson(route('admin.web-asosiasi-profile.update',[$asosiasi]),$data)->assertNoContent();
        
        $this->assertDatabaseHas('web_asosiasi',$data);

        $data['address']="default";
        
        $this->putJson(route('admin.web-asosiasi-profile.update',[$asosiasi]),$data)->assertNoContent();

        $this->assertEquals($asosiasi->refresh()->web->address,'default');

        $this->assertDatabaseCount('web_asosiasi',1);

    }

    public function test_admin_reset_profile()
    {
        $asosiasi = Asosiasi::factory()->create();
        
        $asosiasi->admin()->attach(Auth::user()->id);

        $asosiasi->web()->create([
            'address'=>'default'
        ]);

        $this->deleteJson(route('admin.web-asosiasi-profile.destroy',[$asosiasi]))->assertNoContent();
        
        $this->assertNull($asosiasi->refresh()->web->address);
    }

    
}
