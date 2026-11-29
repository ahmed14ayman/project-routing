<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class NotifyAboutOrderStatusJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public $order)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
         Log::channel('mycustomlog')->debug('notifying about order status for '. $this->order->item);
    }
}
