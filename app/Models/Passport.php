<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Passport extends Model
{
    /** @use HasFactory<\Database\Factories\PassportFactory> */
    use HasFactory;

    protected $fillable = [
           'expiry_date' ,
        'issuing_country' ,
        'passport_number' 
    ];
    public function user(){
        return $this->belongsTo(User::class);
        // return $this->belongsTo(User::class,'foreign_key','owner_key');
        // foreign_key = user_id, owner_key = id
    }
}
