<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    protected $fillable = ['icon', 'title', 'subtitle', 'sort_order', 'is_active'];

    protected $casts = ['is_active' => 'boolean'];

    public const ICONS = [
        'truck' => 'کامیون ارسال',
        'shield' => 'سپر ضمانت',
        'card' => 'کارت پرداخت',
        'head' => 'هدست پشتیبانی',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }
}
