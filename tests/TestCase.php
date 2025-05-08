<?php

namespace Tests;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

abstract class TestCase extends BaseTestCase
{
    public function as_superuser(){
        
        $user= User::where(['username'=>'superuser'])->first();

        if(is_null($user))
        {
            $user = User::create([
                "name"=>"Superuser",
                "username"=>"superuser",
                "role_id"=>(new Role())->typeRole('superuser')->id,
                "password"=>Hash::make('superuser')
            ]);

        }

        $this->actingAs($user);
    }

    public function captchaBypass()
    {
        Validator::extend('captcha',function(){
            return true;
        });
    }

    public function validationBypass(array $rules)
    {  
        $keyword = $rules;

        Validator::resolver(function ($translator, $data, $rules, $messages, $attributes)use($keyword) {
        foreach($keyword as $key)
        {
            unset($rules[$key]);
        }
        return new \Illuminate\Validation\Validator($translator, $data, $rules, $messages, $attributes);
    });  
        
    }
}
