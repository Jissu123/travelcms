<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PackageDetail extends Model
{
    protected $guarded = [];

    protected $casts = [
        'is_active'        => 'boolean',
        'city_days'        => 'array',
        'feature_icons'    => 'array',
        'hero_gallery'     => 'array',
        'route_cards'      => 'array',
        'stay_categories'  => 'array',
        'trip_highlights'  => 'array',
        'inclusions'       => 'array',
        'exclusions'       => 'array',
        'know_before_you_go' => 'array',
        'more_links'       => 'array',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}