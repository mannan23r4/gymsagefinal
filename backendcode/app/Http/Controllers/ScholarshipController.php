<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Scholarship;
use Illuminate\Support\Facades\Auth;


class ScholarshipController extends Controller
{

public function store(Request $request)
{
    // dd($request->all());
    $input = $request->all();
    // return response()->json(['status' => true,'message' => $input]);
    

    // dd($input);
    
    Scholarship::create([
        'fname' => $input ['fname'],
        'lname' => $input ['lname'],
        'studentid' => $input ['studentid'],
        'address1' => $input ['address1'],
        'address2' => $input ['address2'],
        'city' => $input ['city'],
        'state' => $input ['state'],
        'zipcode' => $input ['zipcode'],
        'country' => $input ['country'],

        //Second Page
        'areacode' => $input ['areacode'],
        'phonenumber' => $input ['phonenumber'],
        'email' => $input ['email'],
        'birthdate' => $input ['birthdate'],
        'gender' => $input ['gender'],
        // 'passportphoto' => $input ['passportphoto'],

        //Third Page
        'actmodel' => $input ['actmodel'],
        'yearact' => $input ['yearact'],
        'scoreact' => $input ['scoreact'],

        //fourth page
        'comexam' => $input ['comexam'],
        'comexamselect' => $input ['comexamselect'],

        //fifth page
        'essay' => $input ['essay'],
        'termsandcondition' => $input ['termsandcondition'],
        'user_id'=> auth()->user()->id,

    ]);

    return response()->json(['status' => true,'message' => "Scholarship Form Submitted Successfully"]);

}

public function index()
{
    $scholarship = Scholarship::all();
    return response()->json($scholarship);
}
}
