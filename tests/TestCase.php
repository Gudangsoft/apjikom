<?php

namespace Tests;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;

abstract class TestCase extends BaseTestCase
{
    public function as_superuser(){
        
        $user= User::where(['username'=>'superuser'])->first();

        $this->actingAs($user);
    }
}
