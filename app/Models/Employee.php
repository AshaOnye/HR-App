<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'fullname',
        'dob',
        'phone',
        'email',
        'gender',
        'address',
        'company',
        'department',
        'designation',
        'employment_year',
        'employment_type',
        'passport',
        'role',
        'activation_email',
        'activation_token',
        'is_activated',
        'company_email',
        'password', // important for storing the hashed password
    ];
}
