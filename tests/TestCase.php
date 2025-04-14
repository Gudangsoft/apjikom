<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Validator;

abstract class TestCase extends BaseTestCase
{
    public function as_superuser(){
        
        $user= User::where(['username'=>'superuser'])->first();

        $this->actingAs($user);
    }

    public function captchaBypass()
    {
        Validator::extend('captcha',function(){
            return true;
        });
    }
}
