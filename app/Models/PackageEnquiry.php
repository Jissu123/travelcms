<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class PackageEnquiry extends Model
{
use HasFactory;
protected $fillable = [
'package_id','destination_id','full_name','email','country_code','phone','travel_date',
'traveller_count','message','status',
];
protected $casts = [
'travel_date' => 'date',
];
public function package()
{
return $this->belongsTo(Package::class);
}
public function destination()
{
return $this->belongsTo(Destination::class);
}
}


