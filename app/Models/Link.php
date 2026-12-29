<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Link extends Model
{
    protected $fillable = ['group', 'title', 'url', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public const GROUPS = [
        'nav_main' => 'منوی اصلی هدر',
        'nav_drawer' => 'منوی موبایل (کشویی)',
        'footer_quick' => 'فوتر — دسترسی سریع',
        'footer_service' => 'فوتر — خدمات مشتریان',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function scopeInGroup($query, string $group)
    {
        return $query->where('group', $group);
    }
}
