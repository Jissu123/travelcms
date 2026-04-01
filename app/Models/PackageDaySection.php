<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PackageDaySection extends Model
{
    use HasFactory;

    protected $fillable = [
        'package_day_id',
        'section_type',
        'title',
        'subtitle',
        'icon',
        'layout_style',
        'content_json',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'content_json' => 'array',
        'is_active'    => 'boolean',
    ];

    public function day()
    {
        return $this->belongsTo(PackageDay::class, 'package_day_id');
    }
}