<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
// use Illuminate\Support\Facades\Schedule;
// use Illuminate\Support\Facades\Storage;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');


// Schedule::call(function(){

//     Storage::disk('public')->append('folder1/example.txt', 'This is a new line added to the file at ' . now());

// })->everyFiveSeconds(); // ->everyFiveMinutes(); ->everyMinute(); ->hourly(); ->daily(); ->dailyAt('13:00');  https://laravel.com/docs/scheduling#schedule-frequency-options

// when using laravel scheduler, we need to add a single cron configuration entry to our server that runs the `schedule:run` command every minute `* * * * * cd /path-to-your-project && php artisan schedule:run >> /dev/null 2>&1`