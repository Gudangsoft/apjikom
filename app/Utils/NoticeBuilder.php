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

    public function accountNotVerified()
    {
        if(request()->user()->hasRole('account'))
        {
            return !request()->user()->hasVerifiedEmail();
        }
    }

}