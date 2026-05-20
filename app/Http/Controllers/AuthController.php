<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //
    public function register(Request $request)
    {
        $data = $request->validate([
            "name" => "required|string",
            "email" => "required|email|unique:users,email",
            "password" => "required|"
        ]);

        $user = User::create($data);

        return response()->json([
            "message" => "User registered successfully",
            "user" => $user
        ]);
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            "email" => "required|email",
            "password" => "required|string"
        ]);

        if(!Auth::attempt($request->only('email', 'password'))) {
          return response()->json([
                "message" => "Invalid credentials",
                "status" => false,
            ]);
        }

        $user = Auth::user();

        $token = $user->createToken('myToken')->plainTextToken;

        return response()->json([
            "message" => "User logged in successfully",
            "status" => true,
            "token" => $token,
            "token_type" => "Bearer"
        ]);
    }

    public function profile(Request $request)
    {
       $user = Auth::user();

       return response()->json([
            "status" => true,
            "message"=> "User Profile data",
            "user" => $user
       ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        return response()->json([
            "status" => true,
            "message" => "User logged out successfully"
        ]);
    }   
}
