<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $fillable = ['booking_ref','customer_name','customer_phone','service_type','status','total_amount'];
}
