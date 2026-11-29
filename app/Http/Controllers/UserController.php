<?php

namespace App\Http\Controllers;

use App\Models\User;

class UserController extends Controller
{
    public function show(User $user){
        return $user->email;
    }
    public function create(){
    return 'protected by auth middleware';
    }


}
