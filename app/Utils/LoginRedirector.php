<?php

namespace App\Utils;

class LoginRedirector{

    public static function to(){
        
        $request = app('request');

        $tujuan = $request->segment(1);

        $map = [
            config('app.prefix.super')=>'super.login.create',
            config('app.prefix.admin')=>'admin.login.create',
        ];

        if(array_key_exists($tujuan,$map)){

            return route($map[$tujuan]);

        }

        if($tujuan=='api'){

            if(request()->wantsJson())
            {
                return response()->noContent(401);
            }

            return route('unauthenticated');

        }

        return route('account.login.create');
    }
}