<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Video extends Model
{
    /** @use HasFactory<\Database\Factories\VideoFactory> */
    use HasFactory;


    protected $fillable = [
        'title' ,
        'url'
    ];
    
    public function comments(){
        return $this->morphMany(Comment::class,'commentable');
    }

    public function latestComment(){
        // return $this->morphOne(Comment::class,'commentable')->latestOfMany(); // ->oldestOfMany()
        return $this->morphOne(Comment::class,'commentable')->ofMany('id','max');
    }

       public function tags(){
        return $this->morphToMany(Tag::class,'taggable');
    }
}

