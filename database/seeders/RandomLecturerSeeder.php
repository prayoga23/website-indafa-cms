<?php

namespace Database\Seeders;

use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\StudyProgram;
use App\Support\CampusScopeResolver;
use Illuminate\Database\Seeder;
use Illuminate\Support\Collection;

class RandomLecturerSeeder extends Seeder
{
    /**
     * NIDN seed lama dari 2026_12_13_000001_seed_default_lecturers_per_prodi.php
     * yang aman diganti (hanya jika belum memiliki foto yang diunggah admin).
     */
    private const OLD_SEED_NIDNS = [
        // HKI
        '2104058701', '2112088902', '2101017801', '2115098503',
        // HES
        '2107038801', '2118119001', '2103048202', '2122069103',
        // MBS
        '2109028601', '2114078902', '2102057901', '2125109204',
        // EKOS
        '2106088701', '2119038902', '2105128001', '2128099103',
        // PAI
        '2103017901', '2116048802', '2108098103', '2121079004',
    ];

    public const PRODI_CONFIGS = [
        'hki' => ['faculty_code' => 'syariah', 'name' => 'Hukum Keluarga Islam', 'slug' => 'hukum-keluarga-islam', 'nidn_prefix' => '2101'],
        'hes' => ['faculty_code' => 'syariah', 'name' => 'Hukum Ekonomi Syariah', 'slug' => 'hukum-ekonomi-syariah', 'nidn_prefix' => '2102'],
        'mbs' => ['faculty_code' => 'febit', 'name' => 'Manajemen Bisnis Syariah', 'slug' => 'manajemen-bisnis-syariah', 'nidn_prefix' => '2103'],
        'ekos' => ['faculty_code' => 'febit', 'name' => 'Ekonomi Syariah', 'slug' => 'ekonomi-syariah', 'nidn_prefix' => '2104'],
        'pai' => ['faculty_code' => 'febit', 'name' => 'Pendidikan Agama Islam', 'slug' => 'pendidikan-agama', 'nidn_prefix' => '2105'],
    ];

    public const TEMPLATES = [
        1 => ['position' => 'Ketua Program Studi', 'education' => 'Doktor (S3)'],
        2 => ['position' => 'Sekretaris Program Studi', 'education' => 'Magister (S2)'],
        3 => ['position' => 'Dosen Tetap (Lektor)', 'education' => 'Doktor (S3)'],
        4 => ['position' => 'Dosen Tetap', 'education' => 'Magister (S2)'],
        5 => ['position' => 'Dosen Tetap', 'education' => 'Magister (S2)'],
    ];

    public function run(): void
    {
        self::seedAll();
    }

    public static function seedAll(): void
    {
        Lecturer::whereIn('nidn', self::OLD_SEED_NIDNS)
            ->whereNull('photo')
            ->delete();

        $syariah = CampusScopeResolver::resolveFaculty('syariah')
            ?? Faculty::firstOrCreate(
                ['slug' => 'fakultas-ilmu-syariah'],
                ['name' => "Fakultas Ilmu Syari'ah", 'is_active' => true]
            );

        $febit = CampusScopeResolver::resolveFaculty('febit')
            ?? Faculty::firstOrCreate(
                ['slug' => 'fakultas-tarbiyah'],
                ['name' => 'Fakultas Ekonomi Bisnis dan Tarbiyah', 'is_active' => true]
            );

        $faculties = [
            'syariah' => $syariah,
            'febit' => $febit,
        ];

        foreach (self::PRODI_CONFIGS as $code => $cfg) {
            $faculty = $faculties[$cfg['faculty_code']];
            $prodi = CampusScopeResolver::resolvePrimaryStudyProgram($code);
            if (!$prodi) {
                $prodi = StudyProgram::create([
                    'faculty_id' => $faculty->id,
                    'name' => $cfg['name'],
                    'slug' => $cfg['slug'],
                    'degree' => 'S1',
                    'accreditation' => 'Baik',
                    'is_active' => true,
                ]);
            }

            $prodiIds = CampusScopeResolver::resolveStudyProgramIds($code);
            if (empty($prodiIds)) {
                $prodiIds = [$prodi->id];
            }

            $label = strtoupper($code);

            // Pastikan dosen random yang sudah ada berstatus aktif.
            $generatedNidns = [];
            for ($i = 1; $i <= 5; $i++) {
                $generatedNidns[] = $cfg['nidn_prefix'] . str_pad((string) $i, 6, '0', STR_PAD_LEFT);
            }
            Lecturer::whereIn('nidn', $generatedNidns)
                ->where(function ($q) {
                    $q->where('is_active', 0)->orWhereNull('is_active');
                })
                ->update(['is_active' => 1]);

            $activeCount = Lecturer::whereIn('study_program_id', $prodiIds)
                ->where(function ($q) {
                    $q->where('is_active', 1)->orWhereNull('is_active');
                })
                ->count();

            for ($i = 1; $i <= 5; $i++) {
                if ($activeCount >= 5) {
                    break;
                }

                $name = "Dosen {$i} {$label}";
                $nidn = $cfg['nidn_prefix'] . str_pad((string) $i, 6, '0', STR_PAD_LEFT);

                $existing = Lecturer::where('nidn', $nidn)
                    ->orWhere(function ($q) use ($prodiIds, $name) {
                        $q->whereIn('study_program_id', $prodiIds)
                          ->where('name', $name);
                    })
                    ->first();

                if ($existing) {
                    $dirty = false;
                    if (!in_array((int) $existing->study_program_id, $prodiIds, true)) {
                        $existing->study_program_id = $prodi->id;
                        $dirty = true;
                    }
                    if (!$existing->is_active) {
                        $existing->is_active = true;
                        $dirty = true;
                    }
                    if ($dirty) {
                        $existing->save();
                        $activeCount++;
                    }
                    continue;
                }

                Lecturer::create([
                    'faculty_id' => $prodi->faculty_id ?? $faculty->id,
                    'study_program_id' => $prodi->id,
                    'name' => $name,
                    'nidn' => $nidn,
                    'position' => self::TEMPLATES[$i]['position'],
                    'education' => self::TEMPLATES[$i]['education'],
                    'photo' => null,
                    'is_active' => true,
                ]);

                $activeCount++;
            }
        }
    }

    /**
     * Fallback data random (tanpa menulis ke database) bila migration/seeder belum dijalankan di server.
     *
     * @return Collection<int, object>
     */
    public static function placeholderLecturers(string $prodiCode, string $prodiName): Collection
    {
        $key = strtolower(trim($prodiCode));
        $cfg = self::PRODI_CONFIGS[$key] ?? ['nidn_prefix' => '2199', 'name' => $prodiName];
        $label = strtoupper($key);
        $items = [];

        for ($i = 1; $i <= 5; $i++) {
            $items[] = (object) [
                'name' => "Dosen {$i} {$label}",
                'nidn' => $cfg['nidn_prefix'] . str_pad((string) $i, 6, '0', STR_PAD_LEFT),
                'position' => self::TEMPLATES[$i]['position'],
                'education' => self::TEMPLATES[$i]['education'],
                'photo' => null,
                'studyProgram' => (object) ['name' => $prodiName],
                'is_active' => true,
            ];
        }

        return collect($items);
    }

    /**
     * @return array<int, string>
     */
    public static function generatedNidns(): array
    {
        $nidns = [];
        foreach (self::PRODI_CONFIGS as $cfg) {
            for ($i = 1; $i <= 5; $i++) {
                $nidns[] = $cfg['nidn_prefix'] . str_pad((string) $i, 6, '0', STR_PAD_LEFT);
            }
        }

        return $nidns;
    }
}
