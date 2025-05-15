<?php

namespace Tests\Feature\Auth;

use App\Models\Account;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class AccountUpdatePasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_update_password_via_api()
    {   
        $this->seed();

        /** @var \Illuminate\Contracts\Auth\Authenticatable  $john */

        $john = Account::factory()->create();

        $this->actingAs($john);

        $data=[
            'password'=>'Admin1234!',
            'password_confirmation'=>'Admin1234!',
        ];

        $this->postJson(route('account.update-password'),$data)->assertNoContent();
    }
}
