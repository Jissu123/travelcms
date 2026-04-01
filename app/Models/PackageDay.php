<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageDay extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'day_no',
        'city_name',
        'day_title',
        'day_badge_text',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'hero_gallery',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'hero_gallery' => 'array',
        'is_active'    => 'boolean',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }

    public function sections()
    {
        return $this->hasMany(PackageDaySection::class)
            ->orderBy('sort_order')
            ->orderBy('id');
    }
}