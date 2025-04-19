<?php
namespace App\Utils;

use Illuminate\Support\Facades\Auth;

class NoticeBuilder{

    public function message($value)
    {
        request()->session()->flash('notice',[
            'message'=>$value
        ]);
    }

    public function hasNotice()
    {
        return request()->session()->has('notice');
    }

    public function getMessage()
    {
        return request()->session()->get('notice.message');
    }

    public function pesertaNotVerified()
    {
        if(request()->user()->hasRole('peserta'))
        {
            return !request()->user()->hasVerifiedEmail();
        }
    }

}