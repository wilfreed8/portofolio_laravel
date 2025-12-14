<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Gate;
class PostController extends Controller implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     *
     */

public static function middleware(){
    return [
        new Middleware('auth:sanctum',except:['index','show'])
    ];
}
    public function index()
    {
        //
        $posts = Post::orderByDesc("created_at","desc")->get() ; 
        return $posts ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
        $fields = $request->validate([
            'title' => "required|max:255",
            'body'  => "required"
        ]);
        $post = $request->user()->posts()->create($fields);
        return ["post" => $post] ;
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
        return ["post" => $post] ;
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        //Gate::authorize('modify',[$request->user(),$post]);
        if($request->user()->id!=$post->user_id) return ["message" => "You don't own this post"] ;
        $fields = $request->validate([
            "title" => "required|max:255",
            "body" => "required",
        ]);
         $post->update($fields) ;
         return ["post"=> "post updated"];
         
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,Post $post)
    {
        //Gate::authorize('modify',[$request->user(),$post]);
        if($request->user()->id!=$post->user_id) return ["message" => "You don't own this post"] ;
        $post->delete();
        return ["post" => "post deleted"] ;
    }
}
