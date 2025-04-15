<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Peserta;
use Google\Auth\AccessToken;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

use function PHPUnit\Framework\isNull;

class LoginGoogleController extends Controller
{
    public function create()
    {
        return Socialite::driver('google')->redirect();
    }

    public function store(Peserta $peserta)
    {
        $user = Socialite::driver('google')->user();

        $id = $user->getId();

        $email = $user->getEmail();

        $name = $user->getName();

        $verified = $user?->user['email_verified'] ?? false;

        if($verified)
        {
            $pesertaExist = Peserta::where('email',$email)->first();

            $message = [];

            if(isNull($pesertaExist))
            {
                $pesertaExist = $peserta->createPeserta($name,$email,fake()->password());
                
                $pesertaExist->updateGoogleId($id)->verified();

                $message['newUser'] = true;
            }

            Auth::guard('peserta')->login($pesertaExist);

            return redirect(route('peserta.dashboard'))->with($message);
        }

    }

    public function oneTap(Request $request)
    {
        dump($request->input());

        $credential = $request->credential;

        $auth = new AccessToken();

        $payload = $auth->verify($credential);

        dump($payload);
    }
}
