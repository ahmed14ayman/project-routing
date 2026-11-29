<?php

use App\Http\Controllers\PostApiController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::apiResource('posts', PostApiController::class); // insomnia/postman: http://127.0.0.1:8080/api/posts

Route::get('/spa-auth', function(){ // http://127.0.0.1:8080/api/spa-auth
    return view('testviews.spa-auth.index');
});