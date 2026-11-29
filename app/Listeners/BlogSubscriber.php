<?php

namespace App\Listeners;

use App\Events\CommentAddedEvent;
use App\Events\PostAddedEvent;

class BlogSubscriber {

    public function handleCommentAdded(CommentAddedEvent $event){
        echo $event->comment->content;
    }
    
    public function handlePostAdded(PostAddedEvent $event){
        echo $event->post->title;
    }

    public function subscribe():array{
        return [
            CommentAddedEvent::class => 'handleCommentAdded',
            PostAddedEvent::class => 'handlePostAdded',
        ];
    }
};