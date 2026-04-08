<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function register(Request $request){
         //validate
    $request->validate([
        'name'=> 'required',
        'email'=>'required|email|unique:users',//can not double email in user
        'password'=>'required|min:6'
    ]);
    //passord(1234)
    $user = User::create([
        'name'=> $request->name,
        'email'=> $request->email,
        'password'=> Hash::make($request ->password),
    ]);

    //isert to database then response to client
    return response()->json([
        'message'=> 'Registered successful',
        'user'=>$user
    ],200);

}

    public function login(Request $request){
        $request ->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);
        if(!Auth::attempt($request ->only('email','password'))){
            return response()->json([
                'message' => 'Email or Password Invalid'
            ],401);
        }
    $token =Auth::user()->createToken('laravel-blog-api')->plainTextToken;//key can be expired

    return response()->json([
        'message' => 'login successful',
        'data'=> Auth::user(), //user info
        'token'=>$token
    ]);
    }

    public function logout(){
        $user= Auth::user();
    $user->tokens()-> delete();
    return response()->json([
        'message' =>'logout successful'
    ],200);
    }
}
