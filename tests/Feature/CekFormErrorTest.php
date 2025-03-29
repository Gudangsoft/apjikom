<?php

namespace Tests\Feature;

use App\Http\Requests\AdminRequest;
use App\Rules\FullName;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class CekFormErrorTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_superuser_dengan_username_sembarangan(): void
    {
        $this->artisan('app:startup');

        $this->post(route('super.login.store'),[
            "username"=>"super",
            "password"=>"superuser"
        ])->assertSessionHasErrors(['message'=>__('auth.failed')]);
    }

    public function test_full_name_user_admin_sembarangan()
    {
        $validator = Validator::make(['name'=>'Jn     '],['name'=>[new FullName]]);

        $this->assertFalse($validator->passes());
    }

    public function test_error_attribute_form_translation_indonesia()
    {
        $this->artisan('app:startup');
        
        $this->as_superuser();

        App::setLocale('id');

        $this->postJson(route('super.admin.store'),[])->assertSee('Nama Lengkap');
    }
}
