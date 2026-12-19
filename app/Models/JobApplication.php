<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JobApplication extends Model
{
    protected $fillable = [
        'job_vacancy_id','full_name','email','phone',
        'position','department','cover_letter','cv_url',
        'education','experience','availability',
        'status','notes','is_read',
    ];

    protected $casts = ['is_read' => 'boolean'];

    public function vacancy()
    {
        return $this->belongsTo(JobVacancy::class, 'job_vacancy_id');
    }

    public function getStatusBadgeAttribute(): array
    {
        return match($this->status) {
            'new'         => ['bg-blue-100 text-blue-700',     'New'],
            'reviewed'    => ['bg-amber-100 text-amber-700',   'Reviewed'],
            'shortlisted' => ['bg-green-100 text-green-700',   'Shortlisted'],
            'rejected'    => ['bg-red-100 text-red-700',       'Rejected'],
            'hired'       => ['bg-emerald-100 text-emerald-700','Hired'],
            default       => ['bg-gray-100 text-gray-600',     ucfirst($this->status)],
        };
    }
}
