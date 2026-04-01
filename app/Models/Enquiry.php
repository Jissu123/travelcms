<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Enquiry extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'country_code',
        'destination_id',
        'destination_name',
        'package_name',
        'source_page',
        'form_type',
        'message',
        'status',
    ];
}