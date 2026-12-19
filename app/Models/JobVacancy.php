<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobVacancy extends Model
{
    protected $fillable = [
        'title','department','type','location',
        'requirements','responsibilities','qualifications',
        'salary_range','deadline','vacancies_count',
        'is_active','sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'deadline'  => 'date',
    ];

    public function applications()
    {
        return $this->hasMany(JobApplication::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order')->orderByDesc('created_at');
    }

    public function getTypeBadgeColorAttribute(): string
    {
        return match($this->type) {
            'Full-time' => 'bg-blue-100 text-blue-700',
            'Part-time' => 'bg-amber-100 text-amber-700',
            'Contract'  => 'bg-purple-100 text-purple-700',
            default     => 'bg-gray-100 text-gray-600',
        };
    }
}
