<?php

namespace App\Utils;

class LoginRedirector{

    public static function to(){
        
        $request = app('request');

        $tujuan = $request->segment(1);

        $map = [
            'super'=>'super.login.index',
            'admin'=>'admin.login.index',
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

        return route('peserta.login.index');
    }
}