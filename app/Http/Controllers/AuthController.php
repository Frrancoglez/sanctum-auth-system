<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\RegisterUserRequest;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required'
        ]);

        $user = User::where('email', $request->email)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json([
                'status'  => 'Error',
                'message' => 'Invalid credentials',
            ], 401);
        }

        $token = $user->createToken('authToken')->plainTextToken;

        return response()->json([
            'status' => 'Success',
            'user'   => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email
            ],
            'token'  => $token
        ]);
    }

    public function register(RegisterUserRequest $request)
    {
        $validateData = $request->validated();

        $newUser = User::create([
            'name'     => $validateData['name'],
            'email'    => $validateData['email'],
            'password' => Hash::make($validateData['password'])
        ]);

        return response()->json([
            'status'  => 'Success',
            'message' => 'User created successfully.',
            'data'    => $newUser
        ]);
    }

    public function me(Request $request)
    {
        return response()->json([
            'status'  => 'Success',
            'message' => 'User retrieved successfully.',
            'data'    => $request->user()
        ]);
    }

    public function logout(Request $request){

        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'Success',
            'message' => 'Logged out from all devices.'
        ]);
    }
}
