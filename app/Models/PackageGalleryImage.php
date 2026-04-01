<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageGalleryImage extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_id',
        'category',
        'city_name',
        'title',
        'media_type',
        'image_path',
        'poster_path',
        'caption',
        'is_cover',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_cover'  => 'boolean',
        'is_active' => 'boolean',
    ];

    public function package()
    {
        return $this->belongsTo(Package::class);
    }
}