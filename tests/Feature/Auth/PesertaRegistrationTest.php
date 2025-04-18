<?php

namespace Tests\Feature\Auth;

use App\Models\Peserta;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class PesertaRegistrationTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_peserta_registrasi()
    {
        $this->seed();

        Validator::extend('captcha',function(){
            return true;
        });

        $data = [
            "name"=>"peserta",
            "email"=>"peserta@mail.com",
            "password"=>"admin1234!",
            "password_confirmation"=>"admin1234!",
            "captcha"=>"captcha"
        ];

        $this->postJson(route('peserta.register.store'),$data)->assertCreated();

        $this->assertAuthenticated(config('fortify.guard'));

    }

    public function test_hanya_bisa_akses_register_hanya_5_kali_sejam_berdasarkan_ip()
    {
        $this->seed();
        
        $data = Peserta::factory(6)->rolePeserta()->make()
        ->map(function($f){
            return [
                'name'=>'john scap',
                'email'=>$f['email'],
                'password'=>'Admin!2345',
                'password_confirmation'=>'Admin!2345',
                'captcha'=>'captcha'
            ];
        });
        
        Validator::extend('captcha',function(){
            return true;
        });
        
        foreach ($data->take(5) as $index => $payload) {
            $this->postJson(route('peserta.register.store'), $payload);
            Auth::guard(config('fortify.guard'))->logout();
        }
        
        $this->postJson(route('peserta.register.store'),$data[5])->assertStatus(429);
        
        $this->travel(30)->minutes();
        
        $this->postJson(route('peserta.register.store'),$data[5])->assertStatus(429);

        $this->travel(1)->hours();

        $this->postJson(route('peserta.register.store'),$data[5])->assertCreated();

    }
}
