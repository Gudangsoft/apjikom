<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AccessAccount
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if($request->user()?->hasRole('account'))
        {
            if(!$request->user()->hasDetail())
            {
                if(route('account.completing-profile')==$request->url())
                {
                    return $next($request);
                }

                if($request->wantsJson())
                {
                    return response()->json(['message'=>'Please complete your profile'],403);
                }

                return redirect(route('account.complete-profile.create'));
            }

            return $next($request);
        }

        abort(404,__('auth.unauthorized'));

    }
}
