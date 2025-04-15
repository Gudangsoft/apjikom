<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginPesertaRequest;
use App\Http\Requests\LoginUserRequest;
use App\Models\Peserta;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthManagerController extends Controller
{

    public function createUserToken(LoginUserRequest $request)
    {
        $user = User::where('username',$request->validated('username'))->first();

        if(!$user || !Hash::check($request->validated('password'),$user->password))
        {
            return response()->noContent(401);
        }

        return response()->json(['message'=>$user->createToken('web_'.$user->username)->plainTextToken],201);

    }

    public function createPesertaToken(Request $request)
    {
        $validated = $request->validate([
            'email'=>'required|email|max:255',
            'password'=>'required|max:255',
        ]);

        $user = Peserta::where('email',$validated['email'])->first();

        if(!$user || !Hash::check($validated['password'],$user->password))
        {
            return response()->noContent(401);
        }

        return response()->json(['message'=>$user->createToken('web_'.$user->email)->plainTextToken],201);
    }

    public function super(LoginUserRequest $request)
    {

        if(Auth::attempt($request->validated()) && $request->user()->hasRole('superuser'))
        {
            Auth::setRememberDuration(43200); // A month

            Auth::login($request->user(),true);
            
            return $request->user();
        }

    }

    public function admin(LoginUserRequest $request)
    {
        Auth::setRememberDuration(43200); // A month

        if(Auth::attempt($request->validated(),true))
        {
            return $request->user();
        }
    }

    public function peserta(LoginPesertaRequest $request)
    {
        $auth = [
            'email'=>$request->validated('email'),
            'password'=>$request->validated('password')
        ];

        $remember = boolval($request->validated('remember',false));

        Auth::setRememberDuration(43200); // A month

        if(Auth::guard('peserta')->attempt($auth,$remember))
        {
            return $request->user('peserta');
        }
        
    }

    public function logout(Request $request)
    {

        if(Auth::guard('peserta')->check())
        {
            Auth::guard('peserta')->logout();
        }

        if(Auth::check())
        {
            Auth::logout();
        }

        $request->session()->invalidate();

        $request->session()->regenerateToken();
    }
}
