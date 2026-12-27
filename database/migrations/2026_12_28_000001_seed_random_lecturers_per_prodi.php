<?php

use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\StudyProgram;
use App\Support\CampusScopeResolver;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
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

    public function up(): void
    {
        // Hapus hanya data seed lama (tanpa foto) agar data dosen asli dengan foto tetap aman.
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

        $prodiConfigs = [
            'hki' => ['faculty' => $syariah, 'name' => 'Hukum Keluarga Islam', 'slug' => 'hukum-keluarga-islam', 'nidn_prefix' => '2101'],
            'hes' => ['faculty' => $syariah, 'name' => 'Hukum Ekonomi Syariah', 'slug' => 'hukum-ekonomi-syariah', 'nidn_prefix' => '2102'],
            'mbs' => ['faculty' => $febit, 'name' => 'Manajemen Bisnis Syariah', 'slug' => 'manajemen-bisnis-syariah', 'nidn_prefix' => '2103'],
            'ekos' => ['faculty' => $febit, 'name' => 'Ekonomi Syariah', 'slug' => 'ekonomi-syariah', 'nidn_prefix' => '2104'],
            'pai' => ['faculty' => $febit, 'name' => 'Pendidikan Agama Islam', 'slug' => 'pendidikan-agama', 'nidn_prefix' => '2105'],
        ];

        $templates = [
            1 => ['position' => 'Ketua Program Studi', 'education' => 'Doktor (S3)'],
            2 => ['position' => 'Sekretaris Program Studi', 'education' => 'Magister (S2)'],
            3 => ['position' => 'Dosen Tetap (Lektor)', 'education' => 'Doktor (S3)'],
            4 => ['position' => 'Dosen Tetap', 'education' => 'Magister (S2)'],
            5 => ['position' => 'Dosen Tetap', 'education' => 'Magister (S2)'],
        ];

        foreach ($prodiConfigs as $code => $cfg) {
            $prodi = CampusScopeResolver::resolvePrimaryStudyProgram($code);
            if (!$prodi) {
                $prodi = StudyProgram::create([
                    'faculty_id' => $cfg['faculty']->id,
                    'name' => $cfg['name'],
                    'slug' => $cfg['slug'],
                    'degree' => 'S1',
                    'accreditation' => 'Baik',
                    'is_active' => true,
                ]);
            }

            $prodiIds = CampusScopeResolver::resolveStudyProgramIds($code);
            $existingCount = !empty($prodiIds)
                ? Lecturer::whereIn('study_program_id', $prodiIds)->count()
                : 0;

            $label = strtoupper($code);

            for ($i = 1; $i <= 5; $i++) {
                if ($existingCount >= 5) {
                    break;
                }

                $name = "Dosen {$i} {$label}";
                $nidn = $cfg['nidn_prefix'] . str_pad((string) $i, 6, '0', STR_PAD_LEFT);

                $alreadyExists = !empty($prodiIds) && Lecturer::whereIn('study_program_id', $prodiIds)
                    ->where(function ($q) use ($name, $nidn) {
                        $q->where('name', $name)->orWhere('nidn', $nidn);
                    })
                    ->exists();

                if ($alreadyExists) {
                    continue;
                }

                Lecturer::create([
                    'faculty_id' => $prodi->faculty_id ?? $cfg['faculty']->id,
                    'study_program_id' => $prodi->id,
                    'name' => $name,
                    'nidn' => $nidn,
                    'position' => $templates[$i]['position'],
                    'education' => $templates[$i]['education'],
                    'photo' => null,
                    'is_active' => true,
                ]);

                $existingCount++;
            }
        }
    }

    public function down(): void
    {
        $generatedNidns = [];
        foreach (['2101', '2102', '2103', '2104', '2105'] as $prefix) {
            for ($i = 1; $i <= 5; $i++) {
                $generatedNidns[] = $prefix . str_pad((string) $i, 6, '0', STR_PAD_LEFT);
            }
        }

        Lecturer::whereIn('nidn', $generatedNidns)
            ->whereNull('photo')
            ->delete();
    }
};
