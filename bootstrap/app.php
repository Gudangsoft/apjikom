<?php

use App\Http\Middleware\AccessAccount;
use App\Http\Middleware\AccessAdministrator;
use App\Http\Middleware\AccessSuperuser;
use App\Http\Middleware\SetLocale;
use Carbon\Carbon;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Exceptions\ThrottleRequestsException;
use Illuminate\Http\Request;
use Illuminate\Session\Middleware\StartSession;
use Laravel\Socialite\Two\InvalidStateException;
use Symfony\Component\HttpKernel\Exception\HttpException;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'administrator'=>AccessAdministrator::class,
            'superuser'=>AccessSuperuser::class,
            'account'=>AccessAccount::class
        ]);
        $middleware->statefulApi();
        $middleware->appendToGroup('web',SetLocale::class);
        $middleware->appendToGroup('api',SetLocale::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        $exceptions->render(function(InvalidStateException $e,Request $request){

            if($request->expectsJson()){

                return response(['message'=>__('auth.failed')],401);
            }

            return redirect(route('account.login.create'));

        });

        $exceptions->render(function(ThrottleRequestsException $e,Request $request){

            $retry = $e->getHeaders()['Retry-After'];
            
            if($request->wantsJson()){
                return response()->json([
                    'message' => __('validation.too_many_request'),
                    'retry_after' => $retry ? Carbon::now()->addSeconds($retry)->diffForHumans() : null,
                ], 429);
            }
        });

        $exceptions->render(function(HttpException $e,Request $request){

            if($request->wantsJson())
            {
                if($e->getStatusCode()==401)
                {
                    return response(['message'=>$e->getMessage()],401);
                }

                if($e->getStatusCode()==403 && $e->getMessage()==='Your email address is not verified.')
                {
                    return response()->json(['message'=>__('auth.verify_your_email')],403);
                }
                
                return response()->noContent(404);
            }
        });

        $exceptions->render(function(AuthenticationException $e,Request $request){
            
            if($request->expectsJson()){

                return response(['message'=>__('auth.failed')],401);
            }
        });
        
    })->create();
