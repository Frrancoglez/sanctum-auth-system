<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\UpdateUserRequest;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();

        if($users->isEmpty())
        {
            return response()->json([
                'status' => 'Error',
                'message' => 'There are no registered users.'
            ], 404);
        }

        return response()->json([
            'status'  => 'Success',
            'message' => 'Users founds successfully.',
            'data'    => $users
        ]);
    }

    public function show($id){
        $user = User::find($id);

        if(! $user)
        {
            return response()->json([
                'status' => 'Error',
                'message' => 'User not found.'
            ], 404);
        }

        return response()->json($user);
    }

    public function delete($id)
    {
        $user = User::find($id);

        if(! $user)
        {
            return response()->json([
                'status'  => 'Error',
                'message' => 'User not found.'
            ], 404);
        }

        $user->delete();

        return response()->json([
            'status'  => 'Success',
            'message' => 'User deleted successfully.'   
        ]);
    }

    public function update(UpdateUserRequest $request, $id)
    {
        $user = User::find($id);

        if(! $user)
        {
            return response()->json([
                'status' => 'Error',
                'message' => 'User not found.'
            ], 404);
        }

        $validateData = $request->validated();

        if(isset($validateData['password']))
        {
            $validateData['password'] = Hash::make($validateData['password']);
        }

        $user->update($validateData);

        return response()->json([
            'status'  => 'Success',
            'message' => 'User updated successfully.',
            'data'    => $user
        ]);
    }
}
