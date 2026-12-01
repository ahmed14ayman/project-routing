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

Route::apiResource('posts', PostApiController::class); // insomnia/postman: http://127.0.0.1:8080/api/posts

Route::get('spa-auth',function(){ //http://127.0.0.1:8080/api/spa-auth
    return view('testViews.spa-auth.index');
});

Route::post('/sanctum/token',function(Request $request){ //http://127.0.0.1:8080/api/sanctum/token

    $request->validate([
        'email' =>'required|email',
        'password' =>'required',
        'device_name' => 'required'
    ]);

    $user = User::where('email',$request->email)->first();

    if(! $user || ! Hash::check($request->password ,$user->password)){
        throw ValidationException::withMessages([
            'email' => ['The Provided credentials are incorrect.'],
        ]);
    }

    return $user->createToken($request->device_name)->plainTextToken;


});