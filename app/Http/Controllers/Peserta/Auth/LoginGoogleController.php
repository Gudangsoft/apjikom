<?php

namespace App\Http\Controllers\Peserta\Auth;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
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
            'name'=>$user->getName()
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
        $email = $user['email'];

        $id=$user['id'];

        $name=$user['name'];

        $pesertaExist = Peserta::where('email',$email)->first();

        /** User Baru */

        if(is_null($pesertaExist))
        {
            $pesertaExist = (new Peserta())->createPeserta($name,$email,fake()->password());
            
            $pesertaExist->updateGoogleId($id)->verified();

            Auth::guard('peserta')->login($pesertaExist);

            if(request()->wantsJson()){

                request()->session()->flash('newUser',true);

                return response()->json(['message'=>route('peserta.dashboard')],302);
            }

            return redirect(route('peserta.dashboard'))->with('newUser',true);
        }

        /** User Lama yang sudah linked ke Google Account */

        if($pesertaExist && $pesertaExist->hasGoogleAccount())
        {
            Auth::guard('peserta')->login($pesertaExist);

            if(request()->wantsJson()){
                return response()->json(['message'=>route('peserta.dashboard')],302);
            }

            return redirect(route('peserta.dashboard'));
        }

        /** 
         * 
         * User Lama tapi sudah ada akun sebelumnya 
         * 
         *  - jika belum verified, langsung verify
         *  - jika sudah verified, lanjutkan linked Google Accounta
         * 
         */

        if($pesertaExist && !$pesertaExist->hasGoogleAccount())
        {
            if(!$pesertaExist->hasVerifiedEmail()){$pesertaExist->verified();}

            $pesertaExist->updateGoogleId($id);

            Auth::guard('peserta')->login($pesertaExist);

            if(request()->wantsJson()){
                return response()->json(['message'=>route('peserta.dashboard')],302);
            }

            return redirect(route('peserta.dashboard'));

        }
    }

    public function oneTap(Request $request)
    {

        $credential = $request->validate([
            'credential'=>['required','max:2000']
        ]);

        $auth = new AccessToken();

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
