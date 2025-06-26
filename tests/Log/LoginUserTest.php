<?php

namespace Tests\Log;

use App\Enum\LogAction;
use App\Facades\Utils;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * ADA LOG FILE
 */

class LoginUserTest extends TestCase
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

    public function test_log_superuser_login()
    {
        User::create([
            "name"=>"Superuser",
            "username"=>"superuser",
            "role_id"=>(new Role())->typeRole('superuser')->id,
            "password"=>Hash::make('superuser')
        ]);

        $data = [
            'username'=>'superuser',
            'password'=>'superuser'
        ];

        $this->post(route('super.login.store'),$data);

        $this->assertAuthenticated();

        /** @var App\Models\User $user **/
        
        $user = Auth::user();

        $fileLog = $user->storagePath().DIRECTORY_SEPARATOR.Utils::logFormat();

        $log = $this->disk->get($fileLog);

        $this->assertStringContainsString(LogAction::LOGIN_USER->value,$log);

        $this->assertDatabaseHas('activity_log',['action'=>LogAction::LOGIN_USER->value]);
    }

    public function test_log_admin_login()
    {
        User::factory()->roleAdmin()->create([
            'username'=>'admin'
        ]);

        $data = [
            'username'=>'admin',
            'password'=>'password'
        ];

        $this->post(route('admin.login.store'),$data);

        $this->assertAuthenticated();

        /** @var App\Models\User $admin */
        $admin = Auth::user();

        $fileLog = $admin->storagePath().DIRECTORY_SEPARATOR.Utils::logFormat();

        $log = $this->disk->get($fileLog);

        $this->assertStringContainsString(LogAction::LOGIN_USER->value,$log);

        $this->assertDatabaseHas('activity_log',['action'=>LogAction::LOGIN_USER->value]);

    }

}
