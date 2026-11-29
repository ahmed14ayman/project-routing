<?php

namespace App\Models;

use App\Models\Comment;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Post extends Model
{
    use HasFactory;
    // optional
    use SoftDeletes; // requires deleted_at column in the table
    // protected $table = 'my_posts'; // optional, if the table name is not the plural of the model name
    // protected $primaryKey = 'post_id'; // optional, if the primary key is not id
    // public $timestamps = false; // optional, if the table does not have created_at and updated_at columns
    // protected $connenction = 'sqlite'; // optional, if the model should use a different connection than the default


    protected $fillable = [
        'title',
        'content',
        'user_id'
    ];

    protected $casts = [
        'metadata' => 'array'
    ];

    public function scopeOlderThanYear(Builder $query): void
    {
        $query->where('created_at', '<', now()->subYear());
    }

    public function user(){
        return $this->belongsTo(User::class);
        // $this->belongsTo(User::class, 'foreign_key','owner_key');
    }

    public function image(){
        return $this->morphOne(Image::class,'imageable');
    }

    public function comments(){
        return $this->morphMany(Comment::class,'commentable');
    }

    public function tags(){
        return $this->morphToMany(Tag::class,'taggable');
    }
}
