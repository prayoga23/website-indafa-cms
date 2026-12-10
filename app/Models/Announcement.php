<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $fillable = [
        'faculty_id',
        'study_program_id',
        'unit_code',
        'user_id',
        'title',
        'slug',
        'excerpt',
        'content',
        'publish_date',
        'status',
        'views'
    ];

    protected $casts = [
        'publish_date' => 'date',
        'views' => 'integer',
    ];

    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }

    public function studyProgram()
    {
        return $this->belongsTo(StudyProgram::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scopePublished($query)
    {
        return $query->whereIn('status', ['publish', 'published']);
    }

    public function scopeLatestPublished($query)
    {
        return $query->orderByRaw('COALESCE(publish_date, created_at) DESC')
            ->orderByDesc('id');
    }

    public function getDisplayDateAttribute()
    {
        return $this->publish_date ?? $this->created_at;
    }

    public function getScopeBadgeLabelAttribute(): string
    {
        if ($this->studyProgram) {
            return 'PRODI ' . strtoupper($this->studyProgram->name);
        }
        if ($this->faculty) {
            return strtoupper($this->faculty->name);
        }
        if (!empty($this->unit_code)) {
            return strtoupper($this->unit_code);
        }
        return 'KAMPUS';
    }
}
