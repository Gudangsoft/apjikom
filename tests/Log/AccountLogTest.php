<?php

namespace Tests\Log;

use App\Facades\Utils;
use App\Models\Account;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * ADA LOG FILE
 */

class AccountLogTest extends TestCase
{
    use RefreshDatabase;

    protected $disk;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();

        /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
        $this->disk = Storage::disk('logs');

    }

    protected function tearDown(): void
    {
        parent::tearDown();
        
        $this->disk->deleteDirectory('.');
    }

    public function test_log_created_account()
    {
                
        Config::set('settings.activity_log',true);

        $account = Account::factory()->create();

        $this->assertCount(1,$account->log);
        
        $this->assertDatabaseHas('activity_log',[
            'subject_id'=>$account->id,
            'actor_id'=>'system',
            'action'=>'created'
        ]);

        $fileLog = $account->storagePath().DIRECTORY_SEPARATOR.Utils::logFormat();

        $log = $this->disk->get($fileLog);

        $this->assertStringContainsString('created',$log);
    }

    public function test_log_updated_account()
    {         
        $account = Account::factory()->create();

        $account->update([
            'password'=>Hash::make('new_password')
        ]);

        $account->update([
            'name'=>'John doe'
        ]);

        $this->assertCount(3,$account->log);

        $this->assertDatabaseHas('activity_log',['action'=>'update.password']);

        $this->assertDatabaseHas('activity_log',['action'=>'updated']);
    }

    public function test_jangan_log_saat_logout()
    {
        $account = Account::factory()->create();

        $account->update([
            'remember_token'=>'default'
        ]);

       $this->assertCount(1,$account->log);

    }
}