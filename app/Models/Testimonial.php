<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    protected $fillable = [
        'name', 'role', 'role_am', 'role_ti',
        'rating', 'content', 'content_am', 'content_ti',
        'image', 'is_active', 'sort_order',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getLocalRole(): string
    {
        $locale = app()->getLocale();
        return match($locale) {
            'am' => $this->role_am ?: $this->role,
            'ti' => $this->role_ti ?: $this->role,
            default => $this->role,
        };
    }

    public function getLocalContent(): string
    {
        $locale = app()->getLocale();
        return match($locale) {
            'am' => $this->content_am ?: $this->content,
            'ti' => $this->content_ti ?: $this->content,
            default => $this->content,
        };
    }
}
