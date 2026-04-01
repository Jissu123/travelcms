<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Package extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'package_category',
        'title',
        'slug',
        'badge_text',
        'image_path',
        'hero_gallery',
        'duration_text',
        'duration_days',
        'duration_nights',
        'total_days',
        'actual_price',
        'offer_price',
        'save_amount',
        'rating',
        'review_count',
        'short_description',
        'description',
        'city_day_breakup',
        'feature_icons',
        'highlights',
        'inclusions',
        'exclusions',
        'daily_plans',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'og_image',
        'canonical_url',
        'sort_order',
        'featured',
        'is_active',
    ];

    protected $casts = [
        'hero_gallery'     => 'array',
        'city_day_breakup' => 'array',
        'feature_icons'    => 'array',
        'highlights'       => 'array',
        'inclusions'       => 'array',
        'exclusions'       => 'array',
        'daily_plans'      => 'array',
        'featured'         => 'boolean',
        'is_active'        => 'boolean',
        'actual_price'     => 'decimal:2',
        'offer_price'      => 'decimal:2',
        'save_amount'      => 'decimal:2',
        'rating'           => 'decimal:1',
    ];

    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function enquiries()
    {
        return $this->hasMany(PackageEnquiry::class);
    }

    public function days()
    {
        return $this->hasMany(\App\Models\PackageDay::class)
            ->orderBy('day_no')
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function galleryImages()
    {
        return $this->hasMany(\App\Models\PackageGallery::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }


}