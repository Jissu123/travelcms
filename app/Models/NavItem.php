<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Route;

class NavItem extends Model
{
    protected $fillable = [
        'label',
        'link_type',
        'route_name',
        'url',
        'icon_class',
        'badge_text',
        'badge_variant',
        'sort_order',
        'is_active',
        'open_new_tab',
        'show_in_header',
        'show_in_footer',
        'footer_group',
        'page_title',
        'page_slug',
        'page_content',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'open_new_tab' => 'boolean',
        'show_in_header' => 'boolean',
        'show_in_footer' => 'boolean',
    ];

    public function getResolvedUrlAttribute(): string
    {
        if ($this->link_type === 'page' && $this->page_slug) {
            return route('page.show', $this->page_slug);
        }

        if ($this->link_type === 'route' && $this->route_name && Route::has($this->route_name)) {
            return route($this->route_name);
        }

        if ($this->link_type === 'url' && $this->url) {
            return $this->url;
        }

        return '#';
    }
}