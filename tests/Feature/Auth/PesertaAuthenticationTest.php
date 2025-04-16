<?php

namespace Tests\Feature\Auth;

use App\Models\Peserta;
use Google\Auth\AccessToken;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Laravel\Socialite\Contracts\User;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;
use Mockery;
use Mockery\MockInterface;
use Tests\TestCase;

class PesertaAuthenticationTest extends TestCase
{

    use RefreshDatabase;

    public function test_peserta_login()
    {
        $this->seed();

        $this->captchaBypass();

        $peserta = Peserta::factory()->rolePeserta()->create([
            "password"=>"peserta"
        ]);

        $data=[
            "email"=>$peserta->email,
            "password"=>"peserta",
            "captcha"=>"captcha"
        ];

        $this->postJson(route('peserta.login.store'),$data)->assertRedirect(route('peserta.dashboard'));

        $this->assertAuthenticated('peserta');
    }

    public function test_peserta_login_dengan_remember_me()
    {
        $this->seed();

        $this->captchaBypass();

        $peserta = Peserta::factory()->rolePeserta()->create([
            "password"=>"peserta"
        ]);

        $data=[
            "email"=>$peserta->email,
            "password"=>"peserta",
            "captcha"=>"captcha",
            "remember"=>"on"
        ];

        $this->postJson(route('peserta.login.store'),$data);

        $peserta->refresh();

        $this->assertNotNull($peserta->remember_token);

        $rememberCookie = Cookie::getQueuedCookies()[0];
        
        Auth::forgetGuards();

        $this
            ->flushSession()
            ->withCookie($rememberCookie->getName(),$rememberCookie->getValue())
            ->get(route('peserta.dashboard'))
            ->assertSuccessful();
    }

    public function test_peserta_tidak_bisa_login_dengan_password_salah()
    {
        $this->seed();

        $this->captchaBypass();

        $peserta = Peserta::factory()->rolePeserta()->create([
            "password"=>"peserta"
        ]);

        $data=[
            "email"=>$peserta->email,
            "password"=>"pesert",
            "captcha"=>"captcha"
        ];

        $this->postJson(route('peserta.login.store'),$data)->assertSessionHasErrors('message');

        $this->assertGuest('peserta');
    }

    protected function mockSocialite(array $overrides=[]){
        $default = [
            'sub'=>"117620257545632489455",
            'name'=>'john doe',
            'email'=>'johndoe@mail.com',
            'email_verified'=>true
        ];

        $attributes = array_merge($default,$overrides);

        $user = Mockery::mock(User::class);

        $user->shouldReceive('getId')->andReturn($attributes['sub']);
        $user->shouldReceive('getName')->andReturn($attributes['name']);
        $user->shouldReceive('getEmail')->andReturn($attributes['email']);

        $user->user = $attributes;

        $provider  = Mockery::mock(GoogleProvider::class);

        $provider->shouldReceive('user')->andReturn($user);    
        
        Socialite::shouldReceive('driver')->with('google')->andReturn($provider);
    }


    public function test_peserta_login_dengan_google_account_yang_belum_ada_akunnya()
    {
        
        $this->seed();
    
        $this->mockSocialite();

        $this->get(route('google.callback'))
            ->assertRedirect(route('peserta.dashboard'))
            ->assertSessionHas('newUser',true);

        $this->assertTrue(auth('peserta')->user()->hasVerifiedEmail());

        $this->assertAuthenticated('peserta');
    }

    public function test_peserta_login_dengan_google_account_yang_sudah_ada_google_accountnya()
    {
        $googleId = "1";

        $peserta = Peserta::factory()->rolePeserta()->create([
            'google_id'=>$googleId
        ]);

        $this->mockSocialite([
            'email'=>$peserta['email'],
            'sub'=>$googleId
        ]);

        $this->get(route('google.callback'))->assertRedirect(route('peserta.dashboard'));

        $this->assertAuthenticatedAs($peserta,'peserta');

    }

    public function test_peserta_login_dengan_google_account_yang_sudah_ada_akun_sebelumnya()
    {
        $peserta = Peserta::factory()->rolePeserta()->create();

        $this->mockSocialite([
            'email'=>$peserta['email'],
        ]);

        $this->assertFalse($peserta->hasVerifiedEmail());

        $this->get(route('google.callback'))->assertRedirect(route('peserta.dashboard'));

        $this->assertTrue(auth('peserta')->user()->hasVerifiedEmail());

    }

    public function test_peserta_login_dengan_oneTap()
    {
        $this->markTestSkipped('AccessToken harus diubah manual');

        $user =[
            "sub" => "117620257545632481944",
            "name" => "john doe",
            "given_name" => "john",
            "family_name" => "doe",
            "picture" => "https://lh3.googleusercontent.com/a/ACg8ocJv3txHq7mBG-=s96-c",
            "email" => "johndoe@gmail.com",
            "email_verified" => true,
            "id" => "117620257545632481944",
            "verified_email" => true,
            "link" => null,
        ];

        $credential = [
            'credential'=>'123'
        ];

        $this->mock(AccessToken::class, function (MockInterface $mock) use ($user) {
            $mock->shouldReceive('verify')
                ->andReturn($user);
        });

        $this->postJson(route('google.one-tap'),$credential);

        $this->assertAuthenticated('peserta');

        $this->assertTrue(auth('peserta')->user()->hasVerifiedEmail());
    }

    public function test_peserta_logout()
    {
        $peserta = Peserta::factory()->rolePeserta()->create();

        $this->actingAs($peserta,'peserta');

        $this->postJson(route('logout'));

        $this->assertGuest('peserta');
    }

    public function test_login_google_gagal_invalidState()
    {   
        $this->get(route('google.callback'))->assertRedirect(route('peserta.login.create'));
    }
}
