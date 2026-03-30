<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scholarship extends Model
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
        'studentid',
        'address1',
        'address2',
        'city',
        'state',
        'zipcode',
        'country',

        //second page
        'areacode',
        'phonenumber',
        'email',
        'birthdate',
        'gender',
        // 'passportphoto',

        //third page
        'actmodel',
        'yearact',
        'scoreact',

        //foruth page
        'comexam',
        'comexamselect',

        //fifth page
        'essay',
        'termsandcondition',

        'user_id',
    ];
}
