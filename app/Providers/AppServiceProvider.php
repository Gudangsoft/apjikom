<?php

namespace App\Providers;

use App\Actions\Helper\ActionFinder;
use App\Models\WebConfiguration;
use App\Utils\LoginRedirector;
use App\Utils\MenuBuilder;
use App\Utils\NoticeBuilder;
use App\Utils\Utility;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Foundation\Application;
use Illuminate\Http\Request;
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

        $this->app->singleton('noticer',function(Application $app){
            return new NoticeBuilder;
        });

        $this->app->singleton('utility',function(Application $app){
            return new Utility;
        });

        $this->app->singleton('webconfig',function(Application $app){
            return new WebConfiguration();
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

        Request::macro('limitPage',function(){
            $limit = request('per_page',10);

            $limit = filter_var($limit, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 1, 'max_range' => 1000]
            ]) ?: 10;

            return $limit;
        });
    }
}
