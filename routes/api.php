<?php

use App\Http\Controllers\PostApiController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('posts',PostApiController::class);

Route::get('spa-auth',function(){
    return view('testViews.spa-auth.index');
});
Route::get('sanctum-token',function($request){
    $request->validate([
        'email' => 'require|email',
        'password' => 'require',
        'phone_type' => 'apple'
    ]);
    $user = User::where()
    return $user->createToken($request->device_name)->plainTextToken;
});