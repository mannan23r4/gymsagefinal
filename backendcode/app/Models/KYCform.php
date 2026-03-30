<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KYCform extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */

    protected $fillable = [
        //first page
        'fname',
        'lname',
        'aadharcardno',
        'aadharcardnoimagefront',
        'aadharcardnoimageback',
        'pancardno',
        'pancardnoimagefront',
        'pancardnoimageback',
        'address1',
        'address2',
        'city',
        'state',
        'zipcode',
        'country',
        'areacode',
        'phonenumber',
        'email',
        'birthdate',
        'gender',
        'termsandcondition',
        'user_id',
        'imagepath',
    ];
}
