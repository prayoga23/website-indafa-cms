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
        'download_url',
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

    /**
     * Pastikan kolom scoping pengumuman tersedia meski migrasi belum dijalankan di server.
     */
    public static function ensureScopedColumns(): void
    {
        $table = (new static())->getTable();
        $required = ['faculty_id', 'study_program_id', 'unit_code', 'user_id', 'publish_date', 'download_url'];

        $missing = [];
        foreach ($required as $col) {
            if (!static::hasColumnCached($col)) {
                $missing[] = $col;
            }
        }

        if (empty($missing)) {
            return;
        }

        try {
            Schema::table($table, function ($blueprint) use ($table) {
                if (!Schema::hasColumn($table, 'faculty_id')) {
                    $blueprint->unsignedBigInteger('faculty_id')->nullable()->after('id');
                }
                if (!Schema::hasColumn($table, 'study_program_id')) {
                    $blueprint->unsignedBigInteger('study_program_id')->nullable()->after('faculty_id');
                }
                if (!Schema::hasColumn($table, 'unit_code')) {
                    $blueprint->string('unit_code', 50)->nullable()->after('study_program_id');
                }
                if (!Schema::hasColumn($table, 'user_id')) {
                    $blueprint->unsignedBigInteger('user_id')->nullable()->after('unit_code');
                }
                if (!Schema::hasColumn($table, 'publish_date')) {
                    $blueprint->date('publish_date')->nullable()->after('content');
                }
                if (!Schema::hasColumn($table, 'download_url')) {
                    $blueprint->string('download_url', 2048)->nullable()->after('publish_date');
                }
            });

            foreach ($required as $col) {
                unset(static::$columnExistsCache[$table . '.' . $col]);
            }
        } catch (\Throwable) {
            // Abaikan jika user DB tidak memiliki izin ALTER TABLE
        }
    }

    /**
     * Filter payload hanya menyertakan kolom yang benar-benar ada di tabel.
     *
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    public static function filterExistingColumns(array $data): array
    {
        $filtered = [];
        foreach ($data as $key => $value) {
            if (static::hasColumnCached($key)) {
                $filtered[$key] = $value;
            }
        }
        return $filtered;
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
