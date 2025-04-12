<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginPesertaRequest;
use App\Http\Requests\LoginUserRequest;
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

    public function super(LoginUserRequest $request)
    {

        if(Auth::attempt($request->validated()) && $request->user()->hasRole('superuser'))
        {
            return $request->user();
        }

    }

    public function admin(LoginUserRequest $request)
    {
        if(Auth::attempt($request->validated()))
        {
            return $request->user();
        }
    }

    public function peserta(LoginPesertaRequest $request)
    {
        if(Auth::guard('peserta')->attempt($request->validated()))
        {
            return $request->user('peserta');
        }
        
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();
    }
}
