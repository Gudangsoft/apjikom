<?php

namespace App\Providers;

use App\Actions\Helper\ActionFinder;
use App\Utils\LoginRedirector;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton('action',function(Application $app){
                return new ActionFinder;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        
        Authenticate::redirectUsing(function(){

            return LoginRedirector::to();
            
        });
    }
}
