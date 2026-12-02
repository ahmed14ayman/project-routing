<?php

use App\Http\Controllers\PostApiController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Validation\ValidationException;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('posts',PostApiController::class);

Route::get('spa-auth',function(){
    return view('testViews.spa-auth.index');
});
Route::get('sanctum-token',function($request){
    $request->validate([
        'email' => 'required|email',
        'password' => 'required',
        'device_name' => 'required'
    ]);
    $user = User::where('email',$request->email)->first();

    if(!$user || ! Hash::check($request->password ,$user->password) ){
        throw ValidationException::withMessages([
            'email' => ['The Provided credentials are incorrect.'],
        ]);
    }

    return $user->createToken($request->device_name)->plainTextToken;
});

  