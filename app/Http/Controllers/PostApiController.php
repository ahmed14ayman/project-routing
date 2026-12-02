<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResource;
use App\Models\Post;
use GuzzleHttp\Psr7\Response;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class PostApiController extends Controller implements HasMiddleware
{
    public static function middleware() : array 
    {
        return [
            new Middleware('auth:sanctum',except: ['index','show'])
        ];
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PostResource::collection(Post::orderBy('created_at','desc')->get());
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $post = new Post;
        $post->user_id = $request->user()->id;
        $post->title = $request->title ;
        $post->content = $request->content;
        $post->save();
        return new PostResource($post); 
        
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        
        return new PostResource($post); 
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        if($request->user()->id !== $post->user_id){
            return response()->json([
            'message' => 'You can update your post only'
        ], 403);
        }
        $post->update($request->only('title','content'));

         return new PostResource($post); 
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Post $post)
    {
        if ($request->user()->id !== $post->user_id) {
        return response()->json([
            'message' => 'You can delete your post only'
        ], 403);
    }
        $post->delete();
        return response()->noContent();
    }
}
