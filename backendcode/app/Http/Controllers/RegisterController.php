<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{

public function store(Request $request)
{
    // dd($request->all());
    $input = $request->all();
    // return response()->json(['status' => true,'message' => $input]);
    

    // dd($input);
    
    User::create([
        'fname' => $input ['fname'],

        'lname' => $input ['lname'],
        'email' => $input ['email'],
        'username' => $input ['username'],
        'password' => Hash::make($input ['password']),
        'confirmpassword' => Hash::make($input ['confirmpassword']),
        // 'facode1' => $input ['facode1'],
        // 'facode2' => $input ['facode2'],
        // 'facode3' => $input ['facode3'],
        // 'facode4' => $input ['facode4'],
        // 'facode5' => $input ['facode5'],
        // 'facode6' => $input ['facode6'],
        // 'walletbalance' => $input ['walletbalance'],
        'profilepic' => $input ['profilepic'],
        'role' => $input ['role'],
    ]);

    return response()->json(['status' => true,'message' => "Registration Successfully"]);

    

}


public function index(){
    return User::all();
}

}
