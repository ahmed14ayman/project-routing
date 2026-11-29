<?php

use App\Models\User;
use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('channel-name-{orderId}', function( User $user, int $orderId){
    return true; // if you want to allow all users to listen to this channel, return true
    // return $user->id === Order::findOrNew($orderId)->user_id; // example 
});

Broadcast::channel('chat.{Id}',function($user, $id){
    return true;
}); // When using Pusher Channels, you must enable the "Client Events" option in the "App Settings" section of your application dashboard in order to send client events.