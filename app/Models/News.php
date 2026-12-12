<?php

namespace App\Models;

use App\Support\CampusScopeResolver;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class News extends Model
{
    public const PLACEHOLDER_IMAGE = 'assets/img/news-placeholder.svg';
    protected $fillable = [
        'faculty_id',
        'study_program_id',
        'user_id',
        'title',
        'slug',
        'thumbnail',
        'content',
        'status',
        'published_at',
        'views'
    ];

    protected $casts = [
        'published_at' => 'datetime',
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
        if (static::hasColumnCached('published_at')) {
            return $query->orderByRaw('COALESCE(published_at, created_at) DESC')
                ->orderByDesc('id');
        }

        return $query->orderByDesc('created_at')
            ->orderByDesc('id');
    }

    public function getDisplayDateAttribute()
    {
        return $this->published_at ?? $this->created_at;
    }

    public function getThumbnailUrlAttribute()
    {
        if (empty($this->thumbnail) || $this->thumbnail === '0') {
            return null;
        }

        if (str_starts_with($this->thumbnail, 'http://') || str_starts_with($this->thumbnail, 'https://')) {
            return $this->thumbnail;
        }

        $cleanPath = ltrim($this->thumbnail, '/');
        if (str_starts_with($cleanPath, 'storage/')) {
            return asset($cleanPath);
        }

        return asset('storage/' . $cleanPath);
    }

    public function getFirstContentImageUrlAttribute(): ?string
    {
        if (empty($this->content)) {
            return null;
        }

        if (preg_match('/<img[^>]+src=["\']([^"\']+)["\']/i', $this->content, $matches)) {
            return $matches[1];
        }

        return null;
    }

    public function getEffectiveThumbnailUrlAttribute(): ?string
    {
        return $this->thumbnail_url ?: $this->first_content_image_url;
    }

    public function getDisplayThumbnailUrlAttribute(): string
    {
        return $this->effective_thumbnail_url ?: asset(self::PLACEHOLDER_IMAGE);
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
            return route('frontend.prodi.berita.detail', [$prodiCode, $this->slug]);
        }

        return route('news.show', $this->slug);
    }
}
