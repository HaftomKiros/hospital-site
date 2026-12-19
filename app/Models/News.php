<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    protected $fillable = [
        'title','title_am','title_ti',
        'slug','category',
        'excerpt','excerpt_am','excerpt_ti',
        'body','body_am','body_ti',
        'image','author',
        'event_date','event_location',
        'status','published_at','sort_order','views',
    ];

    protected $casts = [
        'event_date'   => 'date',
        'published_at' => 'datetime',
    ];

    // ── Scopes ────────────────────────────────────────────

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
                     ->orderByDesc('published_at');
    }

    public function scopeCategory($query, string $cat)
    {
        return $query->where('category', $cat);
    }

    // ── Localisation helpers ──────────────────────────────

    public function getLocalTitle(): string
    {
        $l = app()->getLocale();
        return match($l) {
            'am' => $this->title_am ?: $this->title,
            'ti' => $this->title_ti ?: $this->title,
            default => $this->title,
        };
    }

    public function getLocalExcerpt(): string
    {
        $l = app()->getLocale();
        return match($l) {
            'am' => $this->excerpt_am ?: ($this->excerpt ?? ''),
            'ti' => $this->excerpt_ti ?: ($this->excerpt ?? ''),
            default => $this->excerpt ?? '',
        };
    }

    public function getLocalBody(): string
    {
        $l = app()->getLocale();
        return match($l) {
            'am' => $this->body_am ?: ($this->body ?? ''),
            'ti' => $this->body_ti ?: ($this->body ?? ''),
            default => $this->body ?? '',
        };
    }

    // ── Helpers ───────────────────────────────────────────

    public function getCategoryLabelAttribute(): string
    {
        return match($this->category) {
            'news'         => 'News',
            'event'        => 'Event',
            'announcement' => 'Announcement',
            'health-tip'   => 'Health Tip',
            'press'        => 'Press Release',
            default        => ucfirst($this->category),
        };
    }

    public function getCategoryColorAttribute(): string
    {
        return match($this->category) {
            'news'         => 'bg-blue-100 text-blue-700',
            'event'        => 'bg-purple-100 text-purple-700',
            'announcement' => 'bg-amber-100 text-amber-700',
            'health-tip'   => 'bg-green-100 text-green-700',
            'press'        => 'bg-slate-100 text-slate-700',
            default        => 'bg-gray-100 text-gray-700',
        };
    }

    public static function generateSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i    = 1;
        while (static::where('slug', $slug)->exists()) {
            $slug = $base . '-' . $i++;
        }
        return $slug;
    }
}
