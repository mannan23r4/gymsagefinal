<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class LoginController extends Controller
{

    public function check(Request $request)
    {
        // dd($request->all());
        // $credentials = $request->validate([
        //     'email' => [''],
        //     'password' => [''],
        //     'facode1' =>[''],
        //     'facode2' =>[''],
        //     'facode3' =>[''],
        //     'facode4' =>[''],
        //     'facode5' =>[''],
        //     'facode6' =>[''],
        // ]);
        // return response($request->data['password']);


        // if (Auth::attempt($credentials)) {
        //     return response()->json([
        //         'status' => true,
        //         'message' => "Success"
        //     ]);
        // }
        // return response()->json([
        //     'status' => false,
        //     'message' => "False"
        // ]); 

        $getuser = User::where('email', $request->data['email'])->first();

        if ($getuser) {
            if (Hash::check($request->data['password'], $getuser->password)) {
                return response()->json([
                    'status' => true,
                    'message' => "Success",
                    "data" => $getuser
                ]);
            } 
            else {
                return response()->json([
                    'status' => false,
                    'message' => "Password Invalid"
                ]);
            }
        } else {
            return response()->json([
                'status' => false,
                'message' => "Email Does Not Exist"
            ]);
        }
    }
}
