<?php

namespace App\Providers;

use App\Events\ExampleEventEvent;
use App\Listeners\BlogSubscriber;
use App\Listeners\ExampleListener;
use App\Models\Post;
use App\Observers\PostObserver;
use App\View\composers\TestComposer;
use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View as ViewClosureBased;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->configureDefaults();
        RateLimiter::for('rate_limit',function(Request $request){
            // return Limit::perMinute(3)->by($request->ip());
            // return Limit::perSecond(3)->by($request->ip());
            // return $request->user()? Limit::perMinute(10)->by($request->user()->id) : Limit::perMinute(3)->by($request->ip()); // authenticated user can perform more requests
            return $request->user() && $request->user()->id // $request->user()->vipCustomer() 
            ? Limit::none() : Limit::perMinute(3)->by($request->ip());

            });

            View::composer(['testViews.views.viewcomposer','dashboard'],TestComposer::class);
           // View::composer('*',TestComposer::class);

        // Using closure based coposers
        View::composer('testViews.views.viewcomposer',function(ViewClosureBased $view):void{
            $view->with('key_for_closure_based_composer','value_for_closure_based_composer');
            });

        View::share('key_for_all_views','value-for-all-views'); // available for all views

        // Event::listen(
        //     ExampleEventEvent::class,
        //     ExampleListener::class,
        // );
        // Event::subscribe(BlogSubscriber::class);

        // DB::listen(function(QueryExecuted $query){
        //     dump($query->sql);
        //     dump($query->bindings);
        //     dump($query->time);
        // });
        // DB::whenQueryingForLongerThan(500,function($connention, QueryExecuted $event){ // 500 miliseconds
        //     dump($event,$connention);
        // });
        Post::observe(PostObserver::class); // __MODEL_EVENTS__

        Paginator::useBootstrapFive();
        // Paginator::useBootstrapFour();
    }

    /**
     * Configure default behaviors for production-ready applications.
     */
    protected function configureDefaults(): void
    {
        Date::use(CarbonImmutable::class);

        DB::prohibitDestructiveCommands(
            app()->isProduction(),
        );

        Password::defaults(fn (): ?Password => app()->isProduction()
            ? Password::min(12)
                ->mixedCase()
                ->letters()
                ->numbers()
                ->symbols()
                ->uncompromised()
            : null,
        );
    }
}
