<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'category',
        'starting_price',
        'short_desc',
        'long_desc',
        'image_path',
        'banner_images',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'banner_images' => 'array',
    ];

    public function packages()
    {
        return $this->hasMany(\App\Models\Package::class, 'destination_id')
            ->where('is_active', 1)
            ->orderBy('sort_order');
    }
}