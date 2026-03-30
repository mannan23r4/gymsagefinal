<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Posts;
use App\Models\User;

use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{

public function store(Request $request)
{
    // $self = auth()->user();
    // return $self;
    // dd($request->all());
    $input = $request->all();
    // return response()->json(['status' => true,'message' => $input]);
    

    // dd($input);
    
    Posts::create([
        'textpost' => $input ['textpost'],
        'imagepost' => $input ['imagepost'],
        'user_id'=> auth()->user()->id,
    ]);

    return response()->json(['status' => true,'message' => "Post Successfully"]);

}

public function index()
{
    $posts = Posts::where('user_id','=',auth()->user()->id)->get();
    $posts = Posts::latest()->get();
    // $posts = Posts::all();
    return response()->json($posts);
}


}
