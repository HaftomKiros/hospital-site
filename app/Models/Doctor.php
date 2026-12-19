<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    protected $fillable = [
        'department_id',
        'name', 'specialty', 'specialty_am', 'specialty_ti',
        'experience', 'image', 'bio', 'bio_am', 'bio_ti',
        'email', 'phone', 'is_available', 'is_active', 'sort_order',
    ];

    protected $casts = ['is_available' => 'boolean', 'is_active' => 'boolean'];

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getLocalSpecialty(): string
    {
        $locale = app()->getLocale();
        return match($locale) {
            'am' => $this->specialty_am ?: $this->specialty,
            'ti' => $this->specialty_ti ?: $this->specialty,
            default => $this->specialty,
        };
    }

    public function getLocalBio(): string
    {
        $locale = app()->getLocale();
        return match($locale) {
            'am' => $this->bio_am ?: ($this->bio ?? ''),
            'ti' => $this->bio_ti ?: ($this->bio ?? ''),
            default => $this->bio ?? '',
        };
    }
}
