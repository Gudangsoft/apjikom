<?php

namespace App\Http\Controllers\Account\Auth;

use App\Facades\Noticer;
use App\Http\Controllers\Controller;
use App\Models\Account;
use Exception;
use Google\Auth\AccessToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class LoginGoogleController extends Controller
{
    public function create()
    {
        return Socialite::driver('google')->redirect();
    }

    public function store()
    {
        $user = Socialite::driver('google')->user();

        $validUser = [
            'id'=>$user->getId(),
            'email'=>$user->getEmail(),
        ];

        $verified = $user?->user['email_verified'] ?? false;

        if($verified)
        {
            return $this->isVerifiedEmailGoogle($validUser);
        }

        return response(['message'=>__('auth.failed')],401);

    }

    protected function isVerifiedEmailGoogle($user)
    {

        /** Pastikan tidak ada akun user active */

        if(Auth::guard('web')->check())
        {
            if(request()->wantsJson())
            {
                return response(['message'=>__('auth.user_active')],401);
            }

            Noticer::message(__('auth.user_active'));

            return redirect(route('admin.dashboard'));
        }

        $email = $user['email'];

        $id=$user['id'];

        $accountExist = Account::where('email',$email)->first();

        /** User Baru */

        if(is_null($accountExist))
        {
            $accountExist = (new Account())->createAccount($email,fake()->password());
            
            $accountExist->updateGoogleId($id)->verified();

            Auth::guard('account')->login($accountExist);

            $accountExist->logLogin();

            if(request()->wantsJson()){

                return response()->json(['message'=>route('account.dashboard')],302);
            }

            return redirect(route('account.dashboard'));
        }

        /** User Lama yang sudah linked ke Google Account */

        if($accountExist && $accountExist->hasGoogleAccount())
        {
            Auth::guard('account')->login($accountExist);

            $accountExist->logLogin();

            if(request()->wantsJson()){
                return response()->json(['message'=>route('account.dashboard')],302);
            }

            return redirect(route('account.dashboard'));
        }

        /** 
         * 
         * User Lama tapi sudah ada akun sebelumnya 
         * 
         *  - jika belum verified, langsung verify
         *  - jika sudah verified, lanjutkan linked Google Accounta
         * 
         */

        if($accountExist && !$accountExist->hasGoogleAccount())
        {
            if(!$accountExist->hasVerifiedEmail()){$accountExist->verified();}

            $accountExist->updateGoogleId($id);

            Auth::guard('account')->login($accountExist);

            $accountExist->logLogin();

            if(request()->wantsJson()){
                return response()->json(['message'=>route('account.dashboard')],302);
            }

            return redirect(route('account.dashboard'));

        }
    }

    public function oneTap(Request $request)
    {

        $credential = $request->validate([
            'credential'=>['required','max:2000']
        ]);

        $auth = new AccessToken();
        // $auth = app(AccessToken::class);

        try{

            $payload = $auth->verify($credential['credential']);

            if($payload && $payload['email_verified'])
            {
                $payload['id']=$payload['sub'];

                return $this->isVerifiedEmailGoogle($payload);
            }

            return response(['message'=>__('auth.failed')],401);

        }catch(Exception $e)
        {
            return response(['message'=>__('auth.failed')],401);
        }
    }
}
