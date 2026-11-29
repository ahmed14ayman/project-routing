<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ForPusherEvent implements ShouldBroadcastNow // implements ShouldBroadcast - add to queue , ShouldBroadcastNow 
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * Create a new event instance.
     */
    public function __construct(public $order)
    {
        $this->order->status = 'order placed'; // should be set in listener, this can be time consuming process
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return array<int, Channel>
     */
    public function broadcastOn(): array
    {
        
        return [ 
            // new Channel('channel-name-' . $this->order->id), // for public channel - without authentication and authorization
            new PrivateChannel('channel-name-' . $this->order->id), 
        ];
        // return new privateChannel('channel-name-' . $this->order->id); // or single, without array 
    }
}
