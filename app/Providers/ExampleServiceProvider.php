<?php

namespace App\Providers;

use App\Http\Controllers\PhotoController;
use App\Interfaces\ExampleInterface;
use App\Services\EmailNotificationService;
use App\Services\ExampleService1;
use App\Services\ExampleService2;
use App\Services\ExampleServiceImplemetingInterface1;
use App\Services\ExampleServiceImplemetingInterface2;
use App\Services\NotificationDispatcher;
use App\Services\SMSNotificationService;
use Illuminate\Contracts\Foundation\Application;
use Illuminate\Support\ServiceProvider;


class ExampleServiceProvider extends ServiceProvider 
{
    /**
     * Register services.
     */
    public function register(): void
    {
        // echo 'registering things in service container <br>';
        $this->app->singleton(ExampleService1::class,function(Application $app){
            return new ExampleService1($app->make(ExampleService2::class)); // make() resolve from the container
        });
        $this->app->bind(ExampleInterface::class,ExampleServiceImplemetingInterface2::class); 
        // we can conditionally bind here implementation e.g. if(App::environment('local','staging'))

        $this->app->when([PhotoController::class]) // [VideoController::class,AnotherController::class]
        ->needs(ExampleInterface::class)->give(function(){
            return new ExampleServiceImplemetingInterface1();
        });

        $this->app->tag(
            [
            EmailNotificationService::class,
            SMSNotificationService::class
            ], 'ntfcs');


        $this->app->bind(NotificationDispatcher::class,function(){
            return new NotificationDispatcher(...$this->app->tagged('ntfcs')); // resolve all tagged services and pass them to the
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void // call after all service are bound, meaning you have access to all other services that have been registered by th framework
    {
        $app = $this->app->make(ExampleService1::class);
        // echo $app->service1Method() . ' from service provider boot method <br>';
    }
}
