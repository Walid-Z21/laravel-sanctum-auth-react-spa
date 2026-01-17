<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
class UserController extends Controller
{
    public function user_register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user); // session login

        return response()->json([
            'data' => $user,
            'message' => 'User Created Successfully'
        ], 201);
    }

    public function user_login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if(!Auth::attempt($request->only('email','password'))){
            return response()->json([
                'message'=>'Invalid Credentials!'
            ],401);   
        };
        $user=Auth::user();
        $request->session()->regenerate();

        return response()->json([
            'data' => $user,
            'message' => 'Logged In Successfully'
        ]);
    }

    public function user_logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'message' => 'Logged Out Successfully'
        ]);
    }

    public function getUser(Request $request)
    {
        return response()->json([
            'data' => $request->user()
        ]);
    }
}
