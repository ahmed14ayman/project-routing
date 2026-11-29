<?php

use App\Exceptions\CustomException;
use App\Http\Middleware\ExampleMiddleware;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

// use phpDocumentor\Reflection\DocBlock\Tags\Example;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        // channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withBroadcasting(
        __DIR__.'/../routes/channels.php'
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // $middleware->append(ExampleMiddleware::class); // if you want to add middleware to all routes
        $middleware->web(append:[
            ExampleMiddleware::class,
        ]);
        $middleware->alias([
            'example.middleware' => ExampleMiddleware::class,
        ]);
        // $middleware->redirectGuestsTo('/login');
         $middleware->statefulApi();
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // $exceptions->dontReport([
        //     CustomException::class, // then report function from CustomException class is not called
        // ]);
        $exceptions->report(function(CustomException $e) {
            Log::channel('mycustomlog')->warning('message');
        });

        // $exceptions->render(function(CustomException $e, Request $request) {
        //     return response()->view('testViews.errors.customexception', $dataToView = ['error' => $e->getMessage()], 500);
        // });
        $exceptions->render(function(CustomException $e, Request $request) {
            if($request->is('errors-custom-exception')){ // 'api/*'
              return response()->json([
                'message' => 'Record not found. '
              ],404);
            }
        });
    })->withSchedule(function(Schedule $schedule) {
        $schedule->call(function(){
            Storage::disk('public')->append('folder1/example.txt', 'This is a new line added to the file at ' . now());

        })->name('schedule name')->everyFiveSeconds()->withoutOverlapping(); // withoutOverlapping() - job must finish before call second time 
    })->create();
    // $schedule->command('inspire')->hourly();
    // $schedule->command(SendEmails::class), ['Taylor', '--force'])->daily();
    // $schedule->exec('node /home/forge/script.js')->daily();
    // $schedule->job(new Heartbeat, 'heartbeats', 'sqs')->everyFiveMinutes();