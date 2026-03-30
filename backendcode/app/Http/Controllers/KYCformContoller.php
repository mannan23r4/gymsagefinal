<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\KYCform;
use Illuminate\Support\Facades\Auth;


class KYCformController extends Controller
{

public function store(Request $request)
{
    // dd($request->all());
    $input = $request->all();
    // return response()->json(['status' => true,'message' => $input]);
    

    // dd($input);
    
    KYCform::create([
        'fname' => $input ['fname'],
        'lname' => $input ['lname'],
        'aadharcardno' => $input ['aadharcardno'],
        'pancardno' => $input ['pancardno'],
        'address1' => $input ['address1'],
        'address2' => $input ['address2'],
        'city' => $input ['city'],
        'state' => $input ['state'],
        'zipcode' => $input ['zipcode'],
        'country' => $input ['country'],
        'areacode' => $input ['areacode'],
        'phonenumber' => $input ['phonenumber'],
        'email' => $input ['email'],
        'birthdate' => $input ['birthdate'],
        'gender' => $input ['gender'],
        'termsandcondition' => $input ['termsandcondition'],
        'user_id'=> auth()->user()->id,
    ]);

    return response()->json(['status' => true,'message' => "Scholarship Form Submitted Successfully"]);

}

public function index()
{
    $kycform = KYCform::all();
    return response()->json($kycform);
}
}
