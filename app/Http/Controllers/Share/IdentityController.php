<?php

namespace App\Http\Controllers\Share;

use App\Contracts\Identiable;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class IdentityController extends Controller
{
    protected $user = null;

    /**
     * Handle the incoming request.
     */
    public function __invoke(Request $request)
    {
        /** @var \App\Contracts\Identiable $user */
        $user = Auth::user();

        return response()->json($this->getIdentity($user));

    }

    public function getIdentity(Identiable $user)
    {
        return $user->getIdentity();
    }
}
