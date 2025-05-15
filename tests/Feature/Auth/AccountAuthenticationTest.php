<?php

namespace Tests\Feature\Auth;

use App\Models\Account;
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

class AccountAuthenticationTest extends TestCase
{

    use RefreshDatabase;

    public function test_akun_login()
    {
        $this->seed();

        $this->captchaBypass();

        $account = Account::factory()->create([
            "password"=>"account"
        ]);

        $data=[
            "email"=>$account->email,
            "password"=>"account",
            "captcha"=>"captcha"
        ];

        $this->postJson(route('account.login.store'),$data)->assertRedirect(route('account.dashboard'));

        $this->assertAuthenticated('account');
    }

    public function test_akun_login_dengan_remember_me()
    {
        $this->seed();

        $this->captchaBypass();

        $account = Account::factory()->create([
            "password"=>"account"
        ]);

        $data=[
            "email"=>$account->email,
            "password"=>"account",
            "captcha"=>"captcha",
            "remember"=>"on"
        ];

        $this->postJson(route('account.login.store'),$data);

        $account->refresh();

        $this->assertNotNull($account->remember_token);

        $rememberCookie = Cookie::getQueuedCookies()[0];
        
        Auth::forgetGuards();

        $this
            ->flushSession()
            ->withCookie($rememberCookie->getName(),$rememberCookie->getValue())
            ->get(route('account.dashboard'))
            ->assertSuccessful();
    }

    public function test_akun_tidak_bisa_login_dengan_password_salah()
    {
        $this->seed();

        $this->captchaBypass();

        $peserta = Account::factory()->create([
            "password"=>"account"
        ]);

        $data=[
            "email"=>$peserta->email,
            "password"=>"pesert",
            "captcha"=>"captcha"
        ];

        $this->postJson(route('account.login.store'),$data)->assertSessionHasErrors('message');

        $this->assertGuest('account');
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


    public function test_akun_login_dengan_google_account_yang_belum_ada_akunnya()
    {
        
        $this->seed();
    
        $this->mockSocialite();

        $this->get(route('google.callback'))
            ->assertRedirect(route('account.dashboard'));
        
        /** @var App\Models\Account $user */
        $user = Auth::guard('account')->user();

        $this->assertTrue($user->hasVerifiedEmail());

        $this->assertAuthenticated('account');
    }

    public function test_akun_login_dengan_google_account_yang_sudah_ada_google_accountnya()
    {
        $googleId = "1";

        $account = Account::factory()->create([
            'google_id'=>$googleId
        ]);

        $this->mockSocialite([
            'email'=>$account['email'],
            'sub'=>$googleId
        ]);

        $this->get(route('google.callback'))->assertRedirect(route('account.dashboard'));

        $this->assertAuthenticatedAs($account,'account');

    }

    public function test_akun_login_dengan_google_account_yang_sudah_ada_akun_sebelumnya()
    {
        $account = Account::factory()->unverified()->create();

        $this->mockSocialite([
            'email'=>$account['email'],
        ]);

        $this->assertFalse($account->hasVerifiedEmail());

        $this->get(route('google.callback'))->assertRedirect(route('account.dashboard'));

        /** @var App\Models\Account $account  */
        $account = auth('account')->user();

        $this->assertTrue($account->hasVerifiedEmail());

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

        $this->assertAuthenticated('account');

        /** @var App\Models\Account $account  */
        $account = auth('account')->user();

        $this->assertTrue($user->hasVerifiedEmail());
    }

    public function test_akun_logout()
    {
        /** @var \Illuminate\Contracts\Auth\Authenticatable $account */
        $account = Account::factory()->create();

        $this->actingAs($account,'account');

        $this->postJson(route('logout'));

        $this->assertGuest('account');
    }

    public function test_login_google_gagal_invalidState()
    {   
        $this->get(route('google.callback'))->assertRedirect(route('account.login.create'));
    }
}
