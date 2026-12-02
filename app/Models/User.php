<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Models\Project;
use App\Models\Task;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Sanctum\HasApiTokens;
use League\Flysystem\UnixVisibility\PortableVisibilityConverter;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, 
    HasApiTokens,
    TwoFactorAuthenticatable 
    
    ;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'two_factor_secret',
        'two_factor_recovery_codes',
        'remember_token',
    ];

    // protected static function booted():void
    // {
    //     static::addGlobalScope('ancient',
    //     function (Builder $builder){
    //         $builder->where('created_at','<',now()->subYears(2000));
    //     });
    // }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array // but for data types only
    {
        return [
            'email_verified_at' => 'datetime',
            // 'created_at' =>'datetime:Y-m-d',
            // 'is_admin' =>'boolean', // if we access is_admin then cast to boolean
            // 'options'=> 'array', // from json to array 
            'password' => 'hashed',
        ];
    }
    protected function name():Attribute // name column in db, convention db_column_name = dbColumnName()
    {
        return Attribute::make(
            get: fn (string $value,array $attributes) => strtolower($value) . $attributes['email'] // get: An accessor transforms an eloquent attribute value when it is accessed , array $attributes = existing columns
        );
    }

    // protected function password(): Attribute 
    // {
    //     return Attribute::make(
    //         set: fn(string $value) => Hash::make($value) // set: A mutator transforms an Eloquent attribute value when it is set
    //     );
    // }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function passport(){
        return $this->hasOne(Passport::class);
        // $this->hasOne(Passport::class,'foreign_key');
        // $this->hasOne(Passport::class,'foreign_key','local_key');
        // foreign_key = user_id, local = id
    }
    
    public function posts(){

        return $this->hasMany(Post::class);
        // $this->hasMany(Post::class, 'foreign_key,'local_key')

    }

    public function latestPost(){
        // return $this->hasOne(Post::class)->latestOfMany();
        // return $this->hasOne(Post::class)->ofMany('id','max'); // = latestOfMany()
        // return $this->hasOne(Post::class)->ofMany('created_at','min'); // max
        // return $this->hasOne(Post::class)->oldestOfMany();

        return $this->hasOne(Post::class)->ofMany([
            'likes' => 'max',
            'created_at' => 'max' // will work if we have at least two the same likes
        ],
        function(Builder $query){
            // $query->where('created_at','<',now()->subYears(1));
            $query->where('dislikes','<',10);
            });

    
    }
    public function latestPostUpdated(){
        return $this->hasOne(Post::class)->ofMany('updated_at','max');
    }

    public function orders(){
        return $this->hasMany(Order::class);
    }

    public function invoice(){
        return $this->hasOneThrough(
            Invoice::class,
            Order::class,
            'user_id' , // foreign key on the orders table ...
            'order_id', // foreign key on the invoices table ...
            'id' , // local key on the orders table ...
            'id' , // local key on the invoices table ...
        );//->latest(); // order - intermediate model, User->Order->Invoice , Invoice we want to access,
    }

    public function projects(){
        return $this->hasMany(Project::class);
    }

    
    public function tasks(){
        return $this->hasManyThrough(
            Task::class,
            Project::class,
            'user_id', // foreign key on the projects table
            'project_id', // foreign key on the tasks table
            'id', // local key on the tasks table
            'id', // local key on the projects table
        ); // Project - intermediate model, User->Project->Task, Task we want to access,
    }

    public function roles(){
        // return $this->belongsToMany(Role::class);
        // return $this->belongsToMany(Role::class,'role_user','user_id','role_id');
        return $this->belongsToMany(Role::class)->withTimestamps(); // by default, only the created_at , updated_at, user_id, role_id keys will be present on the pivot model. If your intermediate table contains extra attriblutes, you must specify them when defining the relationship
    }

    public function image(){
        return $this->morphOne(Image::class,'imageable');
    }
}
