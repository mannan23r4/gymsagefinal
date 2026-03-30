<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AuthController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth:api', ['except' => ['login', 'register']]);
    }

    public function login(Request $request)
    {
        $email = $request['data']['email'];
        $password = $request['data']['password'];
        // $facode1 = $request['data']['facode1'];
        // $facode2 = $request['data']['facode2'];
        // $facode3 = $request['data']['facode3'];
        // $facode4 = $request['data']['facode4'];
        // $facode5 = $request['data']['facode5'];
        // $facode6 = $request['data']['facode6'];

        $request->validate([
            'data.email' => 'required|string|email',
            'data.password' => 'required|string',
            // 'data.facode1' => 'required',
            // 'data.facode2' => 'required',
            // 'data.facode3' => 'required',
            // 'data.facode4' => 'required',
            // 'data.facode5' => 'required',
            // 'data.facode6' => 'required',

        ]);



        $credentials = $request->only('data.email', 'data.password',);

        $user = User::where('email', $email)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Email does not exist',
            ]);
        }

        if (!Hash::check($password, $user->password)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid password',
            ]);
        }

        // if ($user->active2fa === 1) {
        //     $valid2fa = false;
        //     $stored2fa = $user->facode1 . $user->facode2 . $user->facode3 . $user->facode4 . $user->facode5 . $user->facode6;
        //     $entered2fa = $facode1 . $facode2 . $facode3 . $facode4 . $facode5 . $facode6;
    
        //     if ($stored2fa === $entered2fa) {
        //         $valid2fa = true;
        //     }
    
        //     if (!$valid2fa) {
        //         return response()->json([
        //             'status' => 'error',
        //             'message' => 'Invalid 2FA code',
        //             'stored2fa' => $stored2fa,
        //             'entered2fa' => $entered2fa,
        //         ]);
        //     }
        // }
        $token = Auth::attempt($credentials['data']);

        // if (!$token) {
        //     return response()->json([
        //         'status' => 'error',
        //         'message' => 'unauthorized',
        //     ]);
        // }



        $user = Auth::user();
        return response()->json([
            'status' => true,
            'data' => $user,
            'authorisation' => [
                'token' => $token,
                'type' => 'bearer',
            ]
        ]);
    }


    public function register(Request $request)
    {
        $request->validate([
            // 'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
        ]);

        $user = User::create([
            'fname' => $request->fname,
            'lname' => $request->lname,
            'email' => $request->email,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'confirmpassword' => Hash::make($request->confirmpassword),
            'profilepic' => $request->profilepic,
            // 'facode1' => $request->facode1,
            // 'facode2' => $request->facode2,
            // 'facode3' => $request->facode3,
            // 'facode4' => $request->facode4,
            // 'facode5' => $request->facode5,
            // 'facode6' => $request->facode6,
            'role' => $request->role,
            // 'active2fa' => $request->active2fa,
        ]);
        // return $user;


        $token = Auth::login($user);
        // return $token;
        return response()->json([
            'status' => true,
            'message' => 'User created successfully',
            'user' => $user,
            'authorisation' => [
                'token' => $token,
                'type' => 'bearer',
            ]
        ]);
    }

   
    public function logout()
    {
        Auth::logout();
        return response()->json([
            'status' => 'success',
            'message' => 'Successfully logged out',
        ]);
    }

    public function refresh()
    {
        return response()->json([
            'status' => 'success',
            'user' => Auth::user(),
            'authorisation' => [
                'token' => Auth::refresh(),
                'type' => 'bearer',
            ]
        ]);
    }
}
