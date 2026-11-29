<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class ExampleJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(public $somethingToWorkWith)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // do something heavy here
        sleep(5); 
        Storage::disk('public')->append('folder1/example.txt', $this->somethingToWorkWith->uploaded);
    }
}
