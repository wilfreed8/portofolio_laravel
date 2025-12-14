<?php

namespace App\Http\Controllers;
use App\Models\todo;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class TodoController extends Controller implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     */
    public static function middleware(){
    return [
        new Middleware('auth:sanctum',except:['index','show'])
    ];
}
    public function index()
    {
        return todo::orderByDesc("created_at",'desc')->get() ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $fields = $request->validate(
          [
            "text"=>"required|max:200",
            "priority"=>"required" ,
          ]
        ) ;
       $fields['date'] = now();

      return  $request->user()->todos()->create($fields) ;
    }

    /**
     * Display the specified resource.
     */
    public function show(todo $todo)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, todo $todo)
    {
       if($request->user()->id!=$todo->user_id) return ["message" => "You don't own this todo"] ;
        $fields = $request->validate([
            "text" => "required",
            "priority" => "required",
        ]);
         $todo->update($fields) ;
         return ["todo"=> "todo updated"];
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request , todo $todo)
    {
          if($request->user()->id!=$todo->user_id) return ["message" => "You don't own this todo"] ;
         $todo->delete();
         return ["todo"=> "todo delated"];
    }
}
