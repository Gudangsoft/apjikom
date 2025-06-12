<?php

namespace Tests\Feature\Super;

use App\Models\Asosiasi;
use App\Models\WebConfiguration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ManageWebConfigurationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp():void
    {
        parent::setUp();

        $this->seed();

        $this->as_superuser();
    }

    public function test_superuser_set_main_asosiasi()
    {
        $asosiasi = Asosiasi::factory()->create();

        $asosiasi2 = Asosiasi::factory()->create();

        $data = [
            'key'=>'main_asosiasi',
            'value'=>$asosiasi->id
        ];

        $this->postJson(route('super.set-webconfig'),$data)->assertCreated();

        $this->assertDatabaseHas('web_configuration',$data);

        $data['value']=$asosiasi2->id;

        $this->postJson(route('super.set-webconfig'),$data)->assertCreated();

        $this->assertDatabaseCount('web_configuration',1);
    }

    public function test_supersuser_get_value_from_config()
    {
        $data = [
            'key'=>'main_asosiasi',
            'value'=>'default'
        ];

        WebConfiguration::create($data);

        $this->getJson(route('super.get-webconfig',['config'=>'main_asosiasi']))->assertJson($data);
    }

    public function test_supersuser_remove_value_from_config()
    {
        $data = [
            'key'=>'main_asosiasi',
            'value'=>'default'
        ];

        WebConfiguration::create($data);

        $this->deleteJson(route('super.remove-webconfig',['config'=>'main_asosiasi']))->assertNoContent();

        $this->assertDatabaseEmpty('web_configuration');
    }
}
