<?php

namespace App\Http\Controllers;

use App\Models\myEmail;
use Illuminate\Routing\Controllers\Middleware;
use App\Http\Requests\UpdatemyEmailRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;

class MyEmailController extends Controller implements HasMiddleware
{
    /**
     * Display a listing of the resource.
     */
    public static function middleware(){
    return [
        new Middleware('auth:sanctum',except:['store'])
    ];
}
    public function index(Request $request)
    {
           $user = $request->user() ;
           if($user->email=="hackman@gmail.com"){
              $my_emails =  $request->user()->my_emails()->orderBy("created_at","desc")->get();
              return [
                "my_emails" => $my_emails 
              ];
           }
           else return ["message"=>"Unauthorized"] ;
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //      
           $fields  = $request->validate([
            "name" => "required",
            "email" => "required|email",
            "message" => "required"
           ]);
              $user = User::where('email',"hackman@gmail.com")->first() ;
             
             if($user) {
                return $user->my_emails()->create($fields);
             }
           else return ["message"=>"User admin not found "] ;
    }

    /**
     * Display the specified resource.
     */
    public function show(myEmail $myEmail)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdatemyEmailRequest $request, myEmail $myEmail)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request,myEmail $myEmail)
    {
        $user = $request->user() ;
        if($user->email=="hackman@gmail.com"&& $myEmail->user_id==$user->id){
            $myEmail->delete();
            return [
                "message" => "Email deleted succesfully"
            ];
        }
        else {
            return [
                "erreur" => "une erreur s est produite"
            ];
        }

    }
}
