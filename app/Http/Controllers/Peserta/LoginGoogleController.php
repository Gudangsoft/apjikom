<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use Google\Auth\AccessToken;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;

class LoginGoogleController extends Controller
{
    public function index()
    {
        return Socialite::driver('google')->redirect();
    }

    public function store()
    {
        $user = Socialite::driver('google')->user();

        // dd($user);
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
