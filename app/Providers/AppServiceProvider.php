<?php

namespace App\Providers;

use App\Actions\Helper\ActionFinder;
use App\Utils\LoginRedirector;
use App\Utils\MenuBuilder;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Blade;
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

        $this->app->singleton('menu',function(Application $app){
            return new MenuBuilder;
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::directive('js',function($data){

            return "{{Illuminate\Support\Js::from(".$data.")}}";

        });
        
        Authenticate::redirectUsing(function(){

            return LoginRedirector::to();
            
        });
    }
}
