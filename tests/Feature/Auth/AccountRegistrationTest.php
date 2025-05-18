<?php

namespace Tests\Feature\Auth;

use App\Models\Account;
use App\Notifications\EmailVerifyAccount;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Validator;
use Tests\TestCase;

class AccountRegistrationTest extends TestCase
{
    use RefreshDatabase;
    
    public function test_akun_registrasi_via_fortify()
    {
        $this->seed();

        Notification::fake();

        Validator::extend('captcha',function(){
            return true;
        });

        $data = [
            "email"=>"peserta@mail.com",
            "password"=>"admin1234!",
            "password_confirmation"=>"admin1234!",
            "captcha"=>"captcha"
        ];

        $this->postJson(route('account.register.store'),$data)->assertCreated();

        $this->assertAuthenticated(config('fortify.guard'));

        $user = Auth::guard('account')->user();

        Notification::assertSentTo($user,EmailVerifyAccount::class);
    }

    public function test_akun_registrasi_via_api_register()
    {
        $this->seed();

        $data= [
            'nama'=>'John Doe',
            'email' => 'admin@mail.com',
            'password' => 'Admin1234!',
            'password_confirmation' => 'Admin1234!',
            'alamat' => 'jakarta',
            'kontak' => '0897897879',
            'bidang_ilmu' => 'Manajemen Informatika',
            'profesi' => '1',
            'url_sinta' => 'http://link.com',
            'nama_institusi' => 'STIE Bina cipta',
            'jenis_institusi' => 'Universitas',
            'email_institusi' => 'email@institusi.com',
            'alamat_institusi' => 'karawang',
            'kota_institusi' => 'karawang',
            'negara_institusi' => 'indonesia',
            'referensi' => 'Website'
        ];

        $this->postJson(route('account.register'),$data)->assertStatus(201);

        $this->assertDatabaseHas('accounts',['name'=>'John Doe']);
    }

    public function test_hanya_bisa_akses_register_hanya_5_kali_sejam_berdasarkan_ip()
    {
        // $this->withoutExceptionHandling();

        $this->seed();
        
        $data = Account::factory(6)->make()
        ->map(function($f){
            return [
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
                $this->postJson(route('account.register.store'), $payload);
                Auth::guard(config('fortify.guard'))->logout();
            }

            $this->assertDatabaseCount('accounts',5);
            
        $this->postJson(route('account.register.store'),$data[5])->assertStatus(429);
        
        $this->travel(30)->minutes();
        
        $this->postJson(route('account.register.store'),$data[5])->assertStatus(429);
        
        $this->travel(1)->hours();

        $this->postJson(route('account.register.store'),$data[5])->assertCreated();

    }
}
