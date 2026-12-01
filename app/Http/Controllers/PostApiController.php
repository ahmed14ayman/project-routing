<?php

namespace App\Http\Controllers;

use App\Http\Resources\PostResources;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;


class PostApiController extends Controller implements HasMiddleware
{
    
    public static function middleware() : array 
    {
        return [
            new Middleware('auth:sanctum',except: ['index',])
        ];
    }

   
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return PostResources::collection(Post::orderby('created_at','desc')->get());
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $post = new Post;
        $post->user_id = $request->user()->id;
        $post->title = $request->title;
        $post->content = $request->content;
        $post->save();
        return new PostResources($post);
        
    }
    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        return new PostResources($post);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        if($request->user()->id !== $post->user_id ){
            return response()->json([
                'error'=>'You can only edit your own posts.'
                ],403);
        }

       $post->update($request->only(['title','content']));

        return  new PostResources($post);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, Post $post)
    {
        if($request->user()->id !== $post->user_id){
            return response()->json([
                'error'=>'You can only delete your own posts.'
                ],403);
        }
        $post->delete();
        return response()->json(null,204);
    }
}
