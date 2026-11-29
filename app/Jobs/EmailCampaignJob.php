<?php

namespace App\Jobs;

use Illuminate\Bus\Batchable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;

class EmailCampaignJob implements ShouldQueue
{
    use Queueable, Batchable;

    /**
     * Create a new job instance.
     */
    public function __construct(public $startId, public $endId)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // if($this->endId>1) throw new \Exception('Job Error');
        if($this->endId > 1){
            $this->batch()->cancel(); //then in UI we can check cancelledAt property 
        }
        if($this->batch()->cancelled()){
            return;
        }
        sleep(2);
        Storage::disk('public')->append('folder1/example.txt', 'startId: '. $this->startId . ' - endId: '. $this->endId);
    }}
