<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'brand_name','logo_path','favicon_path',
        'primary_color','accent_color','currency','language',
        'contact_phone','contact_email','contact_address',
        'social_facebook','social_instagram','social_youtube','social_twitter',
        'footer_about'
    ];
}
