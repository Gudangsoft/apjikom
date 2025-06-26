<?php

namespace Tests\Log;

use App\Enum\LogAction;
use App\Facades\Utils;
use App\Models\Account;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * ADA LOG FILE
 */

class LoginAccountTest extends TestCase
{
    use RefreshDatabase;

    protected $disk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $this->disk = Storage::disk('logs');

        Config::set('settings.activity_log',true);
    }

    protected function tearDown(): void
    {
        parent::tearDown();
        
        $this->disk->deleteDirectory('.');
    }

    public function test_log_account_login()
    {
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

        $fileLog = $account->storagePath().DIRECTORY_SEPARATOR.Utils::logFormat();

        $log = $this->disk->get($fileLog);

        $this->assertStringContainsString(LogAction::LOGIN_ACCOUNT->value,$log);

        $this->assertDatabaseHas('activity_log',['action'=>LogAction::LOGIN_ACCOUNT->value]);

    }
}