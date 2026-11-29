<?php

namespace App\Listeners;

use App\Events\ExampleEventEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class ExampleListener /* implements ShouldQueue */  //? __EVENTS__ (as an option, if heavy job like email or http request )
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(ExampleEventEvent $event): void
    {
        // echo 1;
        dump($event->order->product);
    }
}
