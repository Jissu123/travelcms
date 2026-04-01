<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PageSeo extends Model
{
    protected $fillable = [
        'page_key','page_url',
        'meta_title','meta_description','meta_keywords',
        'og_title','og_description','og_image_path',
        'canonical_url','is_active'
    ];
}
