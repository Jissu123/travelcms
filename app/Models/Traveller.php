<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Traveller extends Model
{
protected $fillable = [
    'user_id',
    'name',
    'email',
    'phone',
    'gender',       // ✅ MUST
    'dob',          // ✅ MUST
    'passport_no',
    'passport_expiry'
];
}