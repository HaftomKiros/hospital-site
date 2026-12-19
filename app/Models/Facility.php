<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = [
        'icon', 'title', 'title_am', 'title_ti',
        'description', 'description_am', 'description_ti',
        'image', 'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean'];

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getLocalTitle(): string
    {
        $locale = app()->getLocale();
        return match($locale) {
            'am' => $this->title_am ?: $this->title,
            'ti' => $this->title_ti ?: $this->title,
            default => $this->title,
        };
    }

    public function getLocalDescription(): string
    {
        $locale = app()->getLocale();
        return match($locale) {
            'am' => $this->description_am ?: $this->description,
            'ti' => $this->description_ti ?: $this->description,
            default => $this->description,
        };
    }
}
