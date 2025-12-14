<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //

    public function getPosts(Request $request){
        $posts = $request->user()->posts()->get();
        return $posts;
    }

    public function getTodos(Request $request){
        $todos = $request->user()->todos()->get();
        return $todos;
    }
}
