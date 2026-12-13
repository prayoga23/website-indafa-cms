<?php

use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\StudyProgram;
use App\Support\CampusScopeResolver;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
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

        $prodiSeeds = [
            'hki' => [
                'faculty' => $syariah,
                'name' => 'Hukum Keluarga Islam',
                'slug' => 'hukum-keluarga-islam',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'head' => 'Ustadz Ahmad Rofiqi, M.H.I.',
                'lecturers' => [
                    ['name' => 'Ustadz Ahmad Rofiqi, M.H.I.', 'nidn' => '2104058701', 'position' => 'Ketua Program Studi', 'education' => 'Magister (S2)'],
                    ['name' => 'Ustadz Rahmat Hidayat, M.A.', 'nidn' => '2112088902', 'position' => 'Sekretaris Program Studi', 'education' => 'Magister (S2)'],
                    ['name' => 'Dr. H. Abu Bakar, M.H.I.', 'nidn' => '2101017801', 'position' => 'Dosen Tetap (Lektor)', 'education' => 'Doktor (S3)'],
                    ['name' => 'H. Abdul Ghani, S.H.I., M.H.', 'nidn' => '2115098503', 'position' => 'Dosen Tetap', 'education' => 'Magister (S2)'],
                ],
            ],
            'hes' => [
                'faculty' => $syariah,
                'name' => 'Hukum Ekonomi Syariah',
                'slug' => 'hukum-ekonomi-syariah',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'head' => 'Ustadz Wildan Baihaqi, M.E.',
                'lecturers' => [
                    ['name' => 'Ustadz Wildan Baihaqi, M.E.', 'nidn' => '2107038801', 'position' => 'Ketua Program Studi', 'education' => 'Magister (S2)'],
                    ['name' => 'Ustadz Ahmad Fauzan, M.E.', 'nidn' => '2118119001', 'position' => 'Sekretaris Program Studi', 'education' => 'Magister (S2)'],
                    ['name' => 'Dr. Hj. Nafisah Al-Munawwarah, M.H.I.', 'nidn' => '2103048202', 'position' => 'Dosen Tetap (Lektor)', 'education' => 'Doktor (S3)'],
                    ['name' => 'M. Rizal Pahlevi, S.E.I., M.H.', 'nidn' => '2122069103', 'position' => 'Dosen Tetap', 'education' => 'Magister (S2)'],
                ],
            ],
            'mbs' => [
                'faculty' => $febit,
                'name' => 'Manajemen Bisnis Syariah',
                'slug' => 'manajemen-bisnis-syariah',
                'degree' => 'S1',
                'accreditation' => 'Baik Sekali',
                'head' => 'Ustadz Ahmad Fauzi, M.M.',
                'lecturers' => [
                    ['name' => 'Ustadz Ahmad Fauzi, M.M.', 'nidn' => '2109028601', 'position' => 'Ketua Program Studi', 'education' => 'Magister (S2)'],
                    ['name' => 'Ustadzah Nurul Hidayah, M.M.', 'nidn' => '2114078902', 'position' => 'Sekretaris Program Studi', 'education' => 'Magister (S2)'],
                    ['name' => 'Dr. H. Syamsul Arifin, M.M.', 'nidn' => '2102057901', 'position' => 'Dosen Tetap (Lektor)', 'education' => 'Doktor (S3)'],
                    ['name' => 'M. Iqbal Ramadhan, S.E., M.B.A.', 'nidn' => '2125109204', 'position' => 'Dosen Tetap', 'education' => 'Magister (S2)'],
                ],
            ],
            'ekos' => [
                'faculty' => $febit,
                'name' => 'Ekonomi Syariah',
                'slug' => 'ekonomi-syariah',
                'degree' => 'S1',
                'accreditation' => 'Baik',
                'head' => 'Ustadz Fahmi Azis, M.E.',
                'lecturers' => [
                    ['name' => 'Ustadz Fahmi Azis, M.E.', 'nidn' => '2106088701', 'position' => 'Ketua Program Studi', 'education' => 'Magister (S2)'],
                    ['name' => 'Ustadz Zainal Arifin, M.E.I.', 'nidn' => '2119038902', 'position' => 'Sekretaris Program Studi', 'education' => 'Magister (S2)'],
                    ['name' => 'Dr. Hj. Siti Rahmah, M.E.I.', 'nidn' => '2105128001', 'position' => 'Dosen Tetap (Lektor)', 'education' => 'Doktor (S3)'],
                    ['name' => 'Ahmad Munir, S.E.I., M.E.', 'nidn' => '2128099103', 'position' => 'Dosen Tetap', 'education' => 'Magister (S2)'],
                ],
            ],
            'pai' => [
                'faculty' => $febit,
                'name' => 'Pendidikan Agama Islam',
                'slug' => 'pendidikan-agama',
                'degree' => 'S1',
                'accreditation' => 'B',
                'head' => 'Dr. H. Mulyadi, M.Pd.',
                'lecturers' => [
                    ['name' => 'Dr. H. Mulyadi, M.Pd.', 'nidn' => '2103017901', 'position' => 'Ketua Program Studi', 'education' => 'Doktor (S3)'],
                    ['name' => 'Ustadz M. Hasan Basri, M.Pd.I.', 'nidn' => '2116048802', 'position' => 'Sekretaris Program Studi', 'education' => 'Magister (S2)'],
                    ['name' => 'Dr. H. Abdurrahman Wahid, M.Pd.I.', 'nidn' => '2108098103', 'position' => 'Dosen Tetap (Lektor)', 'education' => 'Doktor (S3)'],
                    ['name' => 'Ustadzah Dewi Masithoh, S.Pd.I., M.Pd.', 'nidn' => '2121079004', 'position' => 'Dosen Tetap', 'education' => 'Magister (S2)'],
                ],
            ],
        ];

        foreach ($prodiSeeds as $code => $seed) {
            $prodi = CampusScopeResolver::resolvePrimaryStudyProgram($code);
            if (!$prodi) {
                $prodi = StudyProgram::create([
                    'faculty_id' => $seed['faculty']->id,
                    'name' => $seed['name'],
                    'slug' => $seed['slug'],
                    'degree' => $seed['degree'],
                    'accreditation' => $seed['accreditation'],
                    'head_of_program' => $seed['head'],
                    'is_active' => true,
                ]);
            }

            $prodiIds = CampusScopeResolver::resolveStudyProgramIds($code);
            $hasLecturers = !empty($prodiIds) && Lecturer::whereIn('study_program_id', $prodiIds)->exists();

            if (!$hasLecturers) {
                foreach ($seed['lecturers'] as $lec) {
                    Lecturer::create([
                        'faculty_id' => $prodi->faculty_id ?? $seed['faculty']->id,
                        'study_program_id' => $prodi->id,
                        'name' => $lec['name'],
                        'nidn' => $lec['nidn'],
                        'position' => $lec['position'],
                        'education' => $lec['education'],
                        'photo' => null,
                        'is_active' => true,
                    ]);
                }
            }
        }
    }

    public function down(): void
    {
        // Do not delete user-managed lecturer records on rollback.
    }
};
