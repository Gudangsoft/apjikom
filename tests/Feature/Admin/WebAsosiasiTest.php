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
            'maps'=>'<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d6525.519813173285!2d106.760332!3d-6.410382!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69e90580913193%3A0x252b7925c88c85a1!2sBukit%20Rivaria%20Sawangan!5e1!3m2!1sid!2sid!4v1750654536830!5m2!1sid!2sid" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>',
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
