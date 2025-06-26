<?php

namespace Tests\Log;

use App\Enum\LogAction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_log_user_update_password()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $data = [
            'user'=>$admin->id,
            'password'=>'administrator'
        ];

        $this->as_superuser();
        
        $this->postJson(route('super.reset-password-user'),$data)->assertStatus(204);

        $admin->refresh();

        $this->assertTrue(Hash::check($data['password'],$admin->password));

        $this->assertDatabaseHas('activity_log',['action'=>LogAction::UPDATE_PASSWORD,'actor_id'=>Auth::user()->id]);
    }

    public function test_log_admin_update_avatar()
    {
        $this->seed();

        $admin = User::factory()->roleAdmin()->create();

        $admin->update([
            'avatar'=>fake()->url()
        ]);

        $this->assertDatabaseHas('activity_log',['action'=>'updated','actor_id'=>'system']);
    }
}