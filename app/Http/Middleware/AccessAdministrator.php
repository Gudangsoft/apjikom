<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AccessAdministrator
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if($request->user()?->hasRole('superuser'))
        {
            return $next($request);
        }

        if($request->user()?->hasRole('administrator')){
            
            return $next($request);
        }
        
        abort(404,__('auth.unauthorized'));
    }
}
