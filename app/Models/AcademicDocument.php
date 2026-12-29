<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class AcademicDocument extends Model
{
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
     * Pastikan kolom scoping & kategori tersedia meskipun migrasi belum sempat dijalankan di server.
     */
    public static function ensureScopedColumns(): void
    {
        $table = (new static())->getTable();
        $required = ['category_title', 'target_scope', 'target_section', 'user_id'];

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
                if (!Schema::hasColumn($table, 'category_title')) {
                    $blueprint->string('category_title')->nullable()->after('name');
                }
                if (!Schema::hasColumn($table, 'target_scope')) {
                    $blueprint->string('target_scope', 100)->default('global')->after('year');
                }
                if (!Schema::hasColumn($table, 'target_section')) {
                    $blueprint->string('target_section', 50)->default('dokumen')->after('target_scope');
                }
                if (!Schema::hasColumn($table, 'user_id')) {
                    $blueprint->unsignedBigInteger('user_id')->nullable()->after('target_section');
                }
            });

            foreach ($required as $col) {
                unset(static::$columnExistsCache[$table . '.' . $col]);
            }
        } catch (\Throwable) {
            // Abaikan jika gagal mengubah skema secara otomatis
        }
    }
    protected $fillable = [
        'name',
        'category_title',
        'file_path',
        'file_extension',
        'year',
        'target_scope',
        'target_section',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Daftar lokasi/halaman tujuan dokumen di website publik.
     *
     * @return array<string, string>
     */
    public static function scopeOptions(): array
    {
        return [
            'global' => 'Halaman Dokumen Utama Kampus (/dokumen)',
            'fakultas:syariah' => "Portal Fakultas Ilmu Syari'ah (FASYA)",
            'fakultas:ebit' => 'Portal Fakultas Ekonomi Bisnis & Tarbiyah (FEBIT)',
            'prodi:pai' => 'Prodi Pendidikan Agama Islam (PAI)',
            'prodi:mbs' => 'Prodi Manajemen Bisnis Syariah (MBS)',
            'prodi:ekos' => 'Prodi Ekonomi Syariah (EKOS)',
            'prodi:hki' => 'Prodi Hukum Keluarga Islam (HKI)',
            'prodi:hes' => 'Prodi Hukum Ekonomi Syariah (HES)',
            'unit:lpm' => 'Lembaga Penjaminan Mutu (LPM)',
            'unit:lp2m' => 'Lembaga Penelitian & Pengabdian (LP2M)',
        ];
    }

    /**
     * Bagian / submenu tempat dokumen ditampilkan.
     *
     * @return array<string, string>
     */
    public static function sectionOptions(): array
    {
        return [
            'dokumen' => 'Dokumen Akademik',
            'persuratan' => 'Formulir Persuratan',
            'jadwal' => 'Jadwal Kuliah',
            'akreditasi' => 'Sertifikat Akreditasi',
            'kalender' => 'Kalender Akademik',
            'kelulusan' => 'Alur Kelulusan',
        ];
    }

    /**
     * Daftar scope tujuan yang diizinkan untuk user login saat ini.
     *
     * @return array<string, string>
     */
    public static function allowedScopesForUser(?User $user): array
    {
        $all = self::scopeOptions();

        if (!$user || $user->isSuperAdmin()) {
            return $all;
        }

        $allowed = [];

        // Prioritaskan prodi milik user paling atas agar langsung terpilih sebagai default
        if (!empty($user->prodi_code) && isset($all['prodi:' . $user->prodi_code])) {
            $key = 'prodi:' . $user->prodi_code;
            $allowed[$key] = $all[$key];
        }

        foreach (['hki', 'hes', 'mbs', 'ekos', 'pai'] as $prodi) {
            $key = 'prodi:' . $prodi;
            if (!isset($allowed[$key]) && $user->canAccessProdi($prodi) && isset($all[$key])) {
                $allowed[$key] = $all[$key];
            }
        }

        if ($user->canAccessPortal('syariah')) {
            $allowed['fakultas:syariah'] = $all['fakultas:syariah'];
        }
        if ($user->canAccessPortal('febit')) {
            $allowed['fakultas:ebit'] = $all['fakultas:ebit'];
        }
        if ($user->canAccessPortal('lpm')) {
            $allowed['unit:lpm'] = $all['unit:lpm'];
        }
        if ($user->canAccessPortal('lp2m')) {
            $allowed['unit:lp2m'] = $all['unit:lp2m'];
        }

        if (empty($allowed)) {
            $allowed['global'] = $all['global'];
        }

        return $allowed;
    }

    /**
     * Kelompokkan koleksi dokumen berdasarkan category_title (pemisah tabel).
     *
     * @param  Collection<int, AcademicDocument>  $documents
     * @return Collection<string, Collection<int, AcademicDocument>>
     */
    public static function groupByCategory(Collection $documents, string $defaultLabel = 'Dokumen Akademik'): Collection
    {
        return $documents->groupBy(function (self $doc) use ($defaultLabel) {
            $cat = trim((string) $doc->category_title);
            return $cat !== '' ? $cat : $defaultLabel;
        });
    }

    /**
     * Cek apakah dokumen ini merupakan tautan eksternal (Google Drive / Docs / URL)
     */
    public function isExternal(): bool
    {
        return Str::startsWith((string) $this->file_path, ['http://', 'https://']);
    }

    /**
     * Accessor untuk mendapatkan URL dokumen yang siap dibuka/diunduh
     */
    public function getUrlAttribute(): string
    {
        if ($this->isExternal()) {
            return $this->file_path;
        }

        return asset('storage/' . $this->file_path);
    }

    /**
     * Accessor untuk label format dokumen yang rapi
     */
    public function getFormatLabelAttribute(): string
    {
        $ext = strtolower($this->file_extension ?? 'gdrive');
        return match ($ext) {
            'pdf' => 'PDF',
            'doc', 'docx', 'word' => 'DOCX',
            'xls', 'xlsx', 'excel', 'sheet', 'sheets' => 'XLSX',
            'ppt', 'pptx', 'presentation', 'slides' => 'PPTX',
            'gdrive', 'docs', 'google_drive', 'drive' => 'Google Docs',
            default => strtoupper($ext),
        };
    }

    public function getTargetScopeLabelAttribute(): string
    {
        $options = self::scopeOptions();
        $scope = $this->target_scope ?: 'global';
        return $options[$scope] ?? strtoupper($scope);
    }

    public function getTargetSectionLabelAttribute(): string
    {
        $sections = self::sectionOptions();
        $section = $this->target_section ?: 'dokumen';
        return $sections[$section] ?? ucfirst($section);
    }
}
