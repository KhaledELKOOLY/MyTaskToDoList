<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'email' => ['required','email', 'max:255'],
            'password'=> ['required'],
        ]);

        if(!Auth::attempt($request->anly('email', 'password')))
        {
            return response()->json([
                'status' => false,
                'message'=> 'Not found'
            ]);
        }

        $user = Auth::user();
        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status'=> true,
            'message' => 'Successfully.',
            'data' => $user,
            'token'=> $token,
        ]);
    }



    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required','string','max:255'],
            'email'=> ['required', 'integer', 'exists:users,id'],
            'password'=>['required','string','min:6', 'confirmed']
        ]);

        $user = User::create([
            'name'=> $request->name,
            'email'=> $request->email,
            'password' => Hash::make($request->password),
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;
        return response()->json([
            'status'=> true,
            'message'=> 'Successfully',
            'user'=> $user,
            'token'=> $token
        ]);
    }


    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status'=> true,
            'message'=> 'Loged out successfully.'
        ]);
    }


    public function deleteAccount(Request $request)
    {
        $Auth = $request->user();
        $Auth->delete();

        return response()->json([
            'status'=> true,
            'message'=> 'Account Deleted successfylly.'
        ]);
    }


    public function myaccount(Request $request)
    {
        return response()->json([
            'user_id' => $request->user()->id,
            'name' => $request->user()->name,
            'email'=> $request->user()->email
        ]);
    }
}
