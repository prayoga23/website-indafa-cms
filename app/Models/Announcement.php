<?php

namespace App\Models;

use App\Support\CampusScopeResolver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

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

    /** @var array<string, bool> */
    protected static array $columnExistsCache = [];

    public static function hasColumnCached(string $column): bool
    {
        $table = (new static())->getTable();
        $key = $table . '.' . $column;

        if (!app()->runningUnitTests() && array_key_exists($key, static::$columnExistsCache)) {
            return static::$columnExistsCache[$key];
        }

        try {
            $exists = Schema::hasColumn($table, $column);
        } catch (\Throwable) {
            $exists = false;
        }

        if (!app()->runningUnitTests()) {
            static::$columnExistsCache[$key] = $exists;
        }

        return $exists;
    }

    public function scopePublished($query)
    {
        return $query->whereIn('status', ['publish', 'published']);
    }

    public function scopeLatestPublished($query)
    {
        if (static::hasColumnCached('publish_date')) {
            return $query->orderByRaw('COALESCE(publish_date, created_at) DESC')
                ->orderByDesc('id');
        }

        return $query->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    public function getDisplayDateAttribute()
    {
        return $this->publish_date ?? $this->created_at;
    }

    public function resolveProdiCode(): ?string
    {
        if (empty($this->study_program_id)) {
            return null;
        }

        return CampusScopeResolver::resolveProdiCodeForStudyProgram($this->studyProgram);
    }

    public function getFrontendUrlAttribute(): string
    {
        $prodiCode = $this->resolveProdiCode();
        if ($prodiCode) {
            return route('frontend.prodi.pengumuman.detail', [$prodiCode, $this->slug]);
        }

        return route('frontend.informasi.pengumuman.detail', $this->slug);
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
