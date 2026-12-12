<?php

namespace App\Support;

use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Models\User;

class CampusScopeResolver
{
    /**
     * Canonical metadata for program studi codes.
     *
     * @return array<string, array<string, mixed>>
     */
    public static function prodiMeta(): array
    {
        return [
            'hki' => [
                'code' => 'hki',
                'label' => 'Prodi Hukum Keluarga Islam (HKI)',
                'faculty_code' => 'syariah',
                'slugs' => ['hukum-keluarga-islam', 'hki', 'ahwal-syakhshiyyah'],
                'name_keywords' => ['Hukum Keluarga', 'HKI', 'Ahwal'],
                'exclude_keywords' => [],
            ],
            'hes' => [
                'code' => 'hes',
                'label' => 'Prodi Hukum Ekonomi Syariah (HES)',
                'faculty_code' => 'syariah',
                'slugs' => ['hukum-ekonomi-syariah', 'hes', 'muamalah'],
                'name_keywords' => ['Hukum Ekonomi', 'HES', 'Muamalah'],
                'exclude_keywords' => [],
            ],
            'mbs' => [
                'code' => 'mbs',
                'label' => 'Prodi Manajemen Bisnis Syariah (MBS)',
                'faculty_code' => 'febit',
                'slugs' => ['manajemen-bisnis-syariah', 'mbs'],
                'name_keywords' => ['Manajemen Bisnis', 'MBS'],
                'exclude_keywords' => [],
            ],
            'ekos' => [
                'code' => 'ekos',
                'label' => 'Prodi Ekonomi Syariah (EKOS)',
                'faculty_code' => 'febit',
                'slugs' => ['ekonomi-syariah', 'ekos', 'eko'],
                'name_keywords' => ['Ekonomi Syariah', 'Ekonomi Islam', 'EKOS'],
                'exclude_keywords' => ['Hukum'],
            ],
            'pai' => [
                'code' => 'pai',
                'label' => 'Prodi Pendidikan Agama Islam (PAI)',
                'faculty_code' => 'febit',
                'slugs' => ['pendidikan-agama', 'pendidikan-agama-islam', 'pai'],
                'name_keywords' => ['Pendidikan Agama', 'PAI'],
                'exclude_keywords' => [],
            ],
        ];
    }

    /**
     * Normalize faculty code aliases ('ebit' <-> 'febit').
     */
    public static function normalizeFacultyCode(?string $code): ?string
    {
        if (!$code) {
            return null;
        }
        $lower = strtolower(trim($code));
        return match ($lower) {
            'ebit', 'febit', 'fakultas-tarbiyah', 'fakultas-ebit' => 'febit',
            'syariah', 'fasya', 'fakultas-ilmu-syariah', 'fakultas-syariah' => 'syariah',
            default => $lower,
        };
    }

    /**
     * Resolve matching StudyProgram models for a given prodi key (e.g. 'pai', 'hki').
     *
     * @return \Illuminate\Support\Collection<int, StudyProgram>
     */
    public static function resolveStudyPrograms(string $prodiCode)
    {
        $key = strtolower(trim($prodiCode));
        $meta = self::prodiMeta()[$key] ?? null;

        if (!$meta) {
            return StudyProgram::where('slug', $key)->get();
        }

        $query = StudyProgram::query()->where(function ($q) use ($meta) {
            $q->whereIn('slug', $meta['slugs']);
            foreach ($meta['name_keywords'] as $kw) {
                $q->orWhere('name', 'like', '%' . $kw . '%');
            }
        });

        foreach ($meta['exclude_keywords'] as $ex) {
            $query->where('name', 'not like', '%' . $ex . '%');
        }

        return $query->get();
    }

    public static function resolvePrimaryStudyProgram(string $prodiCode): ?StudyProgram
    {
        return self::resolveStudyPrograms($prodiCode)->first();
    }

    /**
     * @return array<int, int>
     */
    public static function resolveStudyProgramIds(string $prodiCode): array
    {
        return self::resolveStudyPrograms($prodiCode)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }

    /**
     * Resolve canonical prodi code ('hki', 'hes', 'mbs', 'ekos', 'pai') for a StudyProgram model.
     */
    public static function resolveProdiCodeForStudyProgram(?StudyProgram $studyProgram): ?string
    {
        if (!$studyProgram) {
            return null;
        }

        $slug = strtolower(trim((string) $studyProgram->slug));
        $name = strtolower(trim((string) $studyProgram->name));

        foreach (self::prodiMeta() as $code => $meta) {
            if (in_array($slug, $meta['slugs'], true)) {
                return $code;
            }
        }

        foreach (self::prodiMeta() as $code => $meta) {
            $excluded = false;
            foreach ($meta['exclude_keywords'] as $ex) {
                if (str_contains($name, strtolower($ex))) {
                    $excluded = true;
                    break;
                }
            }
            if ($excluded) {
                continue;
            }
            foreach ($meta['name_keywords'] as $kw) {
                if (str_contains($name, strtolower($kw))) {
                    return $code;
                }
            }
        }

        return null;
    }

    public static function resolveFaculty(string $facultyCode): ?Faculty
    {
        $normalized = self::normalizeFacultyCode($facultyCode);

        if ($normalized === 'syariah') {
            return Faculty::where('slug', 'fakultas-ilmu-syariah')
                ->orWhere('slug', 'like', '%syariah%')
                ->orWhere('name', 'like', '%SYARI%')
                ->first();
        }

        if ($normalized === 'febit') {
            return Faculty::where('slug', 'fakultas-tarbiyah')
                ->orWhere('slug', 'like', '%tarbiyah%')
                ->orWhere('slug', 'like', '%ebit%')
                ->orWhere('name', 'like', '%EKONOMI%')
                ->orWhere('name', 'like', '%TARBIYAH%')
                ->first();
        }

        return Faculty::where('slug', $facultyCode)->first();
    }

    /**
     * Resolve all StudyProgram IDs belonging to a faculty (by FK and canonical prodi map).
     *
     * @return array<int, int>
     */
    public static function resolveFacultyStudyProgramIds(string $facultyCode): array
    {
        $normalized = self::normalizeFacultyCode($facultyCode);
        $ids = [];

        $faculty = self::resolveFaculty($facultyCode);
        if ($faculty) {
            $ids = StudyProgram::where('faculty_id', $faculty->id)
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();
        }

        foreach (self::prodiMeta() as $code => $meta) {
            if ($meta['faculty_code'] === $normalized) {
                $ids = array_merge($ids, self::resolveStudyProgramIds($code));
            }
        }

        return array_values(array_unique($ids));
    }

    /**
     * Canonical searchable unit options for login selector.
     *
     * @return array<int, array<string, string>>
     */
    public static function loginScopeOptions(): array
    {
        return [
            [
                'key' => 'super_admin',
                'label' => 'Super Admin / Rektorat (Pusat)',
                'group' => 'Administrator Utama',
                'keywords' => 'super admin rektorat pusat utama semua',
                'hint' => 'admin@kampus.com',
            ],
            [
                'key' => 'faculty:febit',
                'label' => 'Fakultas Ekonomi Bisnis dan Tarbiyah (FEBIT)',
                'group' => 'Fakultas',
                'keywords' => 'fakultas febit ebit ekonomi bisnis tarbiyah',
                'hint' => 'admin.febit@kampus.com',
            ],
            [
                'key' => 'faculty:syariah',
                'label' => "Fakultas Ilmu Syari'ah (FASYA)",
                'group' => 'Fakultas',
                'keywords' => 'fakultas syariah fasya hukum islam',
                'hint' => 'admin.syariah@kampus.com',
            ],
            [
                'key' => 'prodi:pai',
                'label' => 'Prodi Pendidikan Agama Islam (PAI) - FEBIT',
                'group' => 'Program Studi',
                'keywords' => 'prodi pai pendidikan agama islam febit tarbiyah',
                'hint' => 'admin.pai@kampus.com',
            ],
            [
                'key' => 'prodi:mbs',
                'label' => 'Prodi Manajemen Bisnis Syariah (MBS) - FEBIT',
                'group' => 'Program Studi',
                'keywords' => 'prodi mbs manajemen bisnis syariah febit',
                'hint' => 'dosen.mbs@kampus.com',
            ],
            [
                'key' => 'prodi:ekos',
                'label' => 'Prodi Ekonomi Syariah (EKOS) - FEBIT',
                'group' => 'Program Studi',
                'keywords' => 'prodi ekos eko ekonomi syariah febit',
                'hint' => 'admin.ekos@kampus.com',
            ],
            [
                'key' => 'prodi:hki',
                'label' => "Prodi Hukum Keluarga Islam (HKI) - FASYA",
                'group' => 'Program Studi',
                'keywords' => 'prodi hki hukum keluarga islam syariah fasya ahwal',
                'hint' => 'admin.hki@kampus.com',
            ],
            [
                'key' => 'prodi:hes',
                'label' => "Prodi Hukum Ekonomi Syariah (HES) - FASYA",
                'group' => 'Program Studi',
                'keywords' => 'prodi hes hukum ekonomi syariah muamalah fasya',
                'hint' => 'admin.hes@kampus.com',
            ],
            [
                'key' => 'unit:lpm',
                'label' => 'Lembaga Penjaminan Mutu (LPM)',
                'group' => 'Lembaga & Unit',
                'keywords' => 'lpm lembaga penjaminan mutu spmi ami',
                'hint' => 'admin.lpm@kampus.com',
            ],
            [
                'key' => 'unit:lp2m',
                'label' => 'Lembaga Penelitian & Pengabdian Masyarakat (LP2M)',
                'group' => 'Lembaga & Unit',
                'keywords' => 'lp2m lembaga penelitian pengabdian masyarakat riset kkn',
                'hint' => 'admin.lp2m@kampus.com',
            ],
        ];
    }

    /**
     * Verify whether a user can access the chosen login scope.
     */
    public static function userCanAccessLoginScope(User $user, string $scope): bool
    {
        if ($user->isSuperAdmin()) {
            return true;
        }

        if ($scope === 'super_admin') {
            return false;
        }

        if (str_starts_with($scope, 'faculty:')) {
            $facultyCode = substr($scope, strlen('faculty:'));
            return $user->canAccessPortal($facultyCode);
        }

        if (str_starts_with($scope, 'prodi:')) {
            $prodiCode = substr($scope, strlen('prodi:'));
            return $user->canAccessProdi($prodiCode);
        }

        if (str_starts_with($scope, 'unit:')) {
            $unitCode = substr($scope, strlen('unit:'));
            return $user->canAccessPortal($unitCode);
        }

        return false;
    }

    /**
     * Resolve intended redirect URL for a chosen login scope.
     */
    public static function redirectRouteForScope(string $scope): ?string
    {
        return match ($scope) {
            'super_admin' => route('admin.dashboard', absolute: false),
            'faculty:febit' => route('admin.dashboard.febit', absolute: false),
            'faculty:syariah' => route('admin.dashboard.syariah', absolute: false),
            'unit:lpm' => route('admin.dashboard.lpm', absolute: false),
            'unit:lp2m' => route('admin.dashboard.lp2m', absolute: false),
            'prodi:hki', 'prodi:hes', 'prodi:mbs', 'prodi:ekos', 'prodi:pai' =>
                route('admin.portal-prodi.edit', substr($scope, strlen('prodi:')), absolute: false),
            default => null,
        };
    }
}
