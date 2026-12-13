<?php

namespace Tests\Feature;

use App\Models\AcademicDocument;
use App\Models\Announcement;
use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\News;
use App\Models\StudyProgram;
use App\Models\User;
use App\Models\Vision;
use App\Models\VisionMissionItem;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class CustomerFixesTest extends TestCase
{
    use RefreshDatabase;

    protected Faculty $febit;
    protected Faculty $fasya;
    protected StudyProgram $pai;
    protected StudyProgram $hki;
    protected User $superAdmin;
    protected User $dosenPai;

    protected function setUp(): void
    {
        parent::setUp();

        // AppServiceProvider skips View::share when runningInConsole(); share safe defaults for blade layouts.
        View::share('setting', (object) [
            'campus_name' => 'IAI Darul Falah',
            'name' => 'IAI Darul Falah',
            'logo' => 'logo.png',
            'favicon' => null,
            'email' => 'info@indafa.ac.id',
            'phone' => '08123456789',
            'address' => 'Bondowoso',
            'facebook' => null,
            'instagram' => null,
            'youtube' => null,
        ]);
        View::share('facultiesMenu', collect());
        View::share('studyProgramsMenu', collect());
        View::share('announcements', collect());

        $this->febit = Faculty::firstOrCreate(
            ['slug' => 'fakultas-ekonomi-bisnis-dan-tarbiyah'],
            ['name' => 'Fakultas Ekonomi Bisnis dan Tarbiyah']
        );

        $this->fasya = Faculty::firstOrCreate(
            ['slug' => 'fakultas-ilmu-syariah'],
            ['name' => 'Fakultas Ilmu Syariah']
        );

        // Intentionally use renamed slug 'pendidikan-agama-islam' (not 'pendidikan-agama') to test CampusScopeResolver.
        $existingPai = \App\Support\CampusScopeResolver::resolvePrimaryStudyProgram('pai');
        if ($existingPai) {
            $existingPai->update([
                'faculty_id' => $this->febit->id,
                'name' => 'PENDIDIKAN AGAMA ISLAM',
                'slug' => 'pendidikan-agama-islam',
                'degree' => 'S1',
            ]);
            $this->pai = $existingPai->fresh();
        } else {
            $this->pai = StudyProgram::create([
                'faculty_id' => $this->febit->id,
                'name' => 'PENDIDIKAN AGAMA ISLAM',
                'slug' => 'pendidikan-agama-islam',
                'degree' => 'S1',
            ]);
        }

        $this->hki = StudyProgram::firstOrCreate(
            ['slug' => 'hukum-keluarga-islam'],
            [
                'faculty_id' => $this->fasya->id,
                'name' => 'Hukum Keluarga Islam',
                'degree' => 'S1',
            ]
        );

        $this->superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'admin@kampus.com',
            'role' => 'Super Admin',
        ]);

        $this->dosenPai = User::factory()->create([
            'name' => 'Dosen FEBIT (Prodi PAI)',
            'email' => 'admin.pai@kampus.com',
            'role' => 'Dosen Prodi',
            'faculty_id' => $this->febit->id,
            'faculty_code' => 'febit',
            'study_program_id' => $this->pai->id,
            'prodi_code' => 'pai',
        ]);
    }

    public function test_login_page_renders_searchable_unit_selector_and_redirects_by_scope(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('scopeSearchInput', false);
        $response->assertSee('Prodi Pendidikan Agama Islam (PAI)');

        // Allowed scope for Dosen PAI redirects to prodi dashboard
        $loginAllowed = $this->post('/login', [
            'email' => 'admin.pai@kampus.com',
            'password' => 'password',
            'login_scope' => 'prodi:pai',
        ]);
        $loginAllowed->assertRedirect(route('admin.portal-prodi.edit', 'pai'));
        $this->assertAuthenticatedAs($this->dosenPai);

        $this->post('/logout');

        // Unauthorized scope is rejected and user is logged out
        $loginDenied = $this->post('/login', [
            'email' => 'admin.pai@kampus.com',
            'password' => 'password',
            'login_scope' => 'prodi:hki',
        ]);
        $loginDenied->assertSessionHasErrors('login_scope');
        $this->assertGuest();

        // Super Admin can select any scope (e.g. unit:lpm)
        $loginAdmin = $this->post('/login', [
            'email' => 'admin@kampus.com',
            'password' => 'password',
            'login_scope' => 'unit:lpm',
        ]);
        $loginAdmin->assertRedirect(route('admin.dashboard.lpm'));
    }

    public function test_academic_document_scoping_category_grouping_and_rbac(): void
    {
        // Dosen PAI creates documents in two sub-bab tables for prodi:pai
        $this->actingAs($this->dosenPai)
            ->post(route('admin.document.store'), [
                'name' => 'Akreditasi Jurusan A',
                'category_title' => 'Data Arsip Akreditasi',
                'target_scope' => 'prodi:pai',
                'target_section' => 'dokumen',
                'file_path' => 'https://drive.google.com/file/d/abc123/view',
                'year' => 2026,
            ])
            ->assertRedirect();

        $this->actingAs($this->dosenPai)
            ->post(route('admin.document.store'), [
                'name' => 'Akreditasi Jurusan B',
                'category_title' => 'Data Arsip Akreditasi',
                'target_scope' => 'prodi:pai',
                'target_section' => 'dokumen',
                'file_path' => 'https://drive.google.com/file/d/abc124/view',
                'year' => 2026,
            ])
            ->assertRedirect();

        $this->actingAs($this->dosenPai)
            ->post(route('admin.document.store'), [
                'name' => 'Data 1',
                'category_title' => 'Data Arsip Kelulusan Mahasiswa',
                'target_scope' => 'prodi:pai',
                'target_section' => 'dokumen',
                'file_path' => 'https://drive.google.com/file/d/def456/view',
                'year' => 2026,
            ])
            ->assertRedirect();

        $this->actingAs($this->dosenPai)
            ->post(route('admin.document.store'), [
                'name' => 'Data 2',
                'category_title' => 'Data Arsip Kelulusan Mahasiswa',
                'target_scope' => 'prodi:pai',
                'target_section' => 'dokumen',
                'file_path' => 'https://drive.google.com/file/d/def457/view',
                'year' => 2026,
            ])
            ->assertRedirect();

        // Dosen PAI cannot store into prodi:hki
        $this->actingAs($this->dosenPai)
            ->post(route('admin.document.store'), [
                'name' => 'Dokumen Rahasia HKI',
                'category_title' => 'Panduan',
                'target_scope' => 'prodi:hki',
                'target_section' => 'dokumen',
                'file_path' => 'https://drive.google.com/file/d/xyz/view',
                'year' => 2026,
            ])
            ->assertSessionHasErrors('target_scope');

        // Global document stays on /dokumen, not on /prodi-pai/akademik/dokumen
        $globalDoc = AcademicDocument::create([
            'name' => 'Statuta Kampus',
            'category_title' => 'Regulasi Kampus',
            'file_path' => 'https://drive.google.com/file/d/global1/view',
            'file_extension' => 'link',
            'year' => 2026,
            'target_scope' => 'global',
            'target_section' => 'dokumen',
            'user_id' => $this->superAdmin->id,
        ]);

        // Verify /prodi-pai/akademik/dokumen renders one table per sub-bab, numbered per group
        $paiDocsResponse = $this->get('/prodi-pai/akademik/dokumen');
        $paiDocsResponse->assertStatus(200);
        $paiDocsResponse->assertSee('Data Arsip Akreditasi');
        $paiDocsResponse->assertSee('Akreditasi Jurusan A');
        $paiDocsResponse->assertSee('Akreditasi Jurusan B');
        $paiDocsResponse->assertSee('Data Arsip Kelulusan Mahasiswa');
        $paiDocsResponse->assertSee('Data 1');
        $paiDocsResponse->assertSee('Data 2');
        $paiDocsResponse->assertSee('Buka');
        $paiDocsResponse->assertDontSee('Tautan Cloud / Drive');
        $paiDocsResponse->assertDontSee('Buka Dokumen');
        $paiDocsResponse->assertDontSee('Statuta Kampus');
        $this->assertEquals(2, substr_count($paiDocsResponse->getContent(), 'document-subbab-title'));

        // Verify global /dokumen shows Statuta Kampus in its own category table
        $globalResponse = $this->get('/dokumen');
        $globalResponse->assertStatus(200);
        $globalResponse->assertSee('Statuta Kampus');
        $globalResponse->assertSee('Regulasi Kampus');

        // Verify update works
        $paiDoc = AcademicDocument::where('name', 'Akreditasi Jurusan A')->firstOrFail();
        $this->actingAs($this->dosenPai)
            ->put(route('admin.document.update', $paiDoc->id), [
                'name' => 'Akreditasi Jurusan A Revisi',
                'category_title' => 'Data Arsip Akreditasi',
                'target_scope' => 'prodi:pai',
                'target_section' => 'dokumen',
                'file_path' => 'https://drive.google.com/file/d/abc123/view',
                'year' => 2026,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('academic_documents', [
            'id' => $paiDoc->id,
            'name' => 'Akreditasi Jurusan A Revisi',
        ]);
    }

    public function test_news_custom_published_at_content_image_fallback_and_frontend_visibility(): void
    {
        $this->actingAs($this->dosenPai)
            ->post(route('admin.news.store'), [
                'title' => 'Seminar Nasional Pendidikan Islam 2024',
                'faculty_id' => $this->febit->id,
                'study_program_id' => $this->pai->id,
                'published_at' => '2024-08-17',
                'status' => 'publish',
                'content' => '<p>Liputan kegiatan.</p><img src="https://example.com/seminar-pai.jpg" alt="Seminar">',
            ])
            ->assertRedirect(route('admin.news.index'));

        $news = News::where('title', 'Seminar Nasional Pendidikan Islam 2024')->firstOrFail();
        $this->assertEquals('2024-08-17', $news->published_at->format('Y-m-d'));
        $this->assertEquals('https://example.com/seminar-pai.jpg', $news->effective_thumbnail_url);

        // Shows on Prodi PAI Beranda AND Prodi PAI Berita menu
        $this->get('/prodi-pai')
            ->assertStatus(200)
            ->assertSee('Seminar Nasional Pendidikan Islam 2024')
            ->assertSee('https://example.com/seminar-pai.jpg', false);

        $this->get('/prodi-pai/berita')
            ->assertStatus(200)
            ->assertSee('Seminar Nasional Pendidikan Islam 2024')
            ->assertSee('https://example.com/seminar-pai.jpg', false);

        // Shows on Fakultas FEBIT Beranda AND Fakultas FEBIT Berita menu
        $this->get('/fakultas-ebit')
            ->assertStatus(200)
            ->assertSee('Seminar Nasional Pendidikan Islam 2024');

        $this->get('/fakultas-ebit/berita')
            ->assertStatus(200)
            ->assertSee('Seminar Nasional Pendidikan Islam 2024');

        // Shows on Home and Informasi Berita
        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Seminar Nasional Pendidikan Islam 2024');

        $this->get('/informasi/berita')
            ->assertStatus(200)
            ->assertSee('Seminar Nasional Pendidikan Islam 2024');
    }

    public function test_announcements_sync_from_admin_to_prodi_fakultas_and_home(): void
    {
        $this->actingAs($this->dosenPai)
            ->post(route('admin.announcements.store'), [
                'title' => 'Pelaksanaan UTS PAI Genap',
                'faculty_id' => $this->febit->id,
                'study_program_id' => $this->pai->id,
                'publish_date' => '2026-12-09',
                'status' => 'publish',
                'content' => '<p>Jadwal UTS Prodi PAI dilaksanakan pekan depan.</p>',
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $this->get('/prodi-pai/pengumuman')
            ->assertStatus(200)
            ->assertSee('Pelaksanaan UTS PAI Genap');

        $this->get('/fakultas-ebit/pengumuman')
            ->assertStatus(200)
            ->assertSee('Pelaksanaan UTS PAI Genap');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('Pelaksanaan UTS PAI Genap');

        $this->get('/informasi/pengumuman')
            ->assertStatus(200)
            ->assertSee('Pelaksanaan UTS PAI Genap');
    }

    public function test_lecturers_appear_on_prodi_even_when_slug_renamed_and_navbar_links_profil_dosen(): void
    {
        Lecturer::create([
            'faculty_id' => $this->febit->id,
            'study_program_id' => $this->pai->id,
            'name' => 'Dr. Ahmad Fauzi, M.Pd.I',
            'nidn' => '2109088801',
            'position' => 'Kaprodi PAI',
            'education' => 'Pendidikan Agama Islam',
            'is_active' => true,
        ]);

        // Prodi dosen page finds lecturer despite slug being 'pendidikan-agama-islam'
        $this->get('/prodi-pai/dosen')
            ->assertStatus(200)
            ->assertSee('Dr. Ahmad Fauzi, M.Pd.I');

        // Main profil-dosen page & navbar link work
        $this->get('/profil-dosen')
            ->assertStatus(200)
            ->assertSee('Dr. Ahmad Fauzi, M.Pd.I');

        $this->get('/')
            ->assertStatus(200)
            ->assertSee('/profil-dosen', false);
    }

    public function test_prodi_news_stays_on_prodi_page_and_detail_shows_placeholder_image_when_no_photo_uploaded(): void
    {
        $this->actingAs($this->dosenPai)
            ->post(route('admin.news.store'), [
                'title' => 'Arsip Kegiatan PAI 2022',
                'faculty_id' => $this->febit->id,
                'study_program_id' => $this->pai->id,
                'published_at' => '2022-05-10',
                'status' => 'publish',
                'content' => '<p>Dokumentasi kegiatan prodi PAI tahun 2022 tanpa foto.</p>',
            ])
            ->assertRedirect(route('admin.news.index'));

        $news = News::where('title', 'Arsip Kegiatan PAI 2022')->firstOrFail();
        $this->assertEquals('2022-05-10', $news->published_at->format('Y-m-d'));

        $expectedProdiDetailUrl = route('frontend.prodi.berita.detail', ['pai', $news->slug]);

        // Prodi Beranda and Prodi Berita link to prodi detail URL and use clean empty placeholder
        $this->get('/prodi-pai')
            ->assertStatus(200)
            ->assertSee($expectedProdiDetailUrl, false)
            ->assertSee('assets/img/news-placeholder.svg', false)
            ->assertDontSee('assets/img/blog-1.jpg', false);

        $this->get('/prodi-pai/berita')
            ->assertStatus(200)
            ->assertSee($expectedProdiDetailUrl, false)
            ->assertSee('assets/img/news-placeholder.svg', false);

        // Indafa Home & Informasi Berita also route prodi-owned news to prodi detail page
        $this->get('/')
            ->assertStatus(200)
            ->assertSee($expectedProdiDetailUrl, false)
            ->assertSee('assets/img/news-placeholder.svg', false)
            ->assertDontSee('assets/img/blog-1.jpg', false);

        // Prodi detail page keeps PRODI PAI navbar and renders image placeholder
        $this->get($expectedProdiDetailUrl)
            ->assertStatus(200)
            ->assertSee('PRODI PAI')
            ->assertSee('Arsip Kegiatan PAI 2022')
            ->assertSee('assets/img/news-placeholder.svg', false)
            ->assertSee('2022');

        // Main news detail route also renders placeholder image
        $this->get(route('news.show', $news->slug))
            ->assertStatus(200)
            ->assertSee('assets/img/news-placeholder.svg', false);
    }

    public function test_prodi_and_fakultas_announcements_and_news_details_keep_subweb_context(): void
    {
        $this->actingAs($this->dosenPai)
            ->post(route('admin.announcements.store'), [
                'title' => 'Jadwal Yudisium Prodi PAI',
                'faculty_id' => $this->febit->id,
                'study_program_id' => $this->pai->id,
                'publish_date' => '2026-12-09',
                'status' => 'publish',
                'content' => '<p>Pengumuman resmi yudisium Prodi PAI.</p>',
            ])
            ->assertRedirect(route('admin.announcements.index'));

        $announcement = Announcement::where('title', 'Jadwal Yudisium Prodi PAI')->firstOrFail();
        $prodiAnnUrl = route('frontend.prodi.pengumuman.detail', ['pai', $announcement->slug]);
        $fakultasAnnUrl = route('frontend.fakultas.pengumuman.detail', ['ebit', $announcement->slug]);

        $this->get('/prodi-pai/pengumuman')
            ->assertStatus(200)
            ->assertSee($prodiAnnUrl, false);

        $this->get($prodiAnnUrl)
            ->assertStatus(200)
            ->assertSee('PRODI PAI')
            ->assertSee('Jadwal Yudisium Prodi PAI');

        $this->get('/fakultas-ebit/pengumuman')
            ->assertStatus(200)
            ->assertSee($fakultasAnnUrl, false);

        $this->get($fakultasAnnUrl)
            ->assertStatus(200)
            ->assertSee('FAKULTAS EKONOMI BISNIS DAN TARBIYAH (FEBIT)')
            ->assertSee('Jadwal Yudisium Prodi PAI');
    }

    public function test_lecturers_use_clean_profile_placeholder_and_prodi_defaults(): void
    {
        $this->actingAs($this->dosenPai)
            ->get(route('admin.lecturers.create'))
            ->assertStatus(200);

        Lecturer::create([
            'faculty_id' => $this->febit->id,
            'study_program_id' => $this->pai->id,
            'name' => 'Ustadzah Siti Aminah, M.Pd.',
            'nidn' => '2109088899',
            'position' => 'Dosen Tetap PAI',
            'education' => 'S2 PAI',
            'is_active' => true,
        ]);

        $this->get('/prodi-pai/dosen')
            ->assertStatus(200)
            ->assertSee('Ustadzah Siti Aminah, M.Pd.')
            ->assertSee('assets/img/ketua-lpm.png', false)
            ->assertDontSee('volunteers-1.jpg', false);

        $this->get('/profil-dosen')
            ->assertStatus(200)
            ->assertSee('Ustadzah Siti Aminah, M.Pd.')
            ->assertSee('assets/img/ketua-lpm.png', false)
            ->assertDontSee('volunteers-1.jpg', false);
    }

    public function test_every_prodi_has_seeded_lecturers_and_displays_identical_card_layout(): void
    {
        foreach (['hki', 'hes', 'mbs', 'ekos', 'pai'] as $prodiCode) {
            $response = $this->get('/prodi-' . $prodiCode . '/dosen');
            $response->assertStatus(200);
            $response->assertDontSee('Profil Dosen Belum Tersedia');
            $response->assertSee('assets/img/ketua-lpm.png', false);
            $response->assertSee('NUPTK / NIDN.');
        }
    }

    public function test_visi_misi_updates_work_across_vision_portal_prodi_portal_and_study_program(): void
    {
        // 1. Admin Visi & Misi Kampus (even when existing Vision row id != 1)
        Vision::create(['vision_text' => 'Visi Lama Kampus']);
        $secondVision = Vision::create(['vision_text' => 'Visi Kedua']);
        // Delete id=1 to simulate non-1 primary key
        Vision::where('id', '!=', $secondVision->id)->delete();

        $this->actingAs($this->superAdmin)
            ->post(route('admin.vision.update'), ['vision_text' => 'Visi Kampus Terbaru 2030'])
            ->assertRedirect();

        $this->assertEquals('Visi Kampus Terbaru 2030', Vision::first()->vision_text);

        // Add, update, and delete VisionMissionItem
        $this->actingAs($this->superAdmin)
            ->post(route('admin.vision.item.store'), [
                'type' => 'mission',
                'content' => 'Misi Awal Kampus',
                'order_position' => 1,
            ])
            ->assertRedirect();

        $item = VisionMissionItem::where('content', 'Misi Awal Kampus')->firstOrFail();

        $this->actingAs($this->superAdmin)
            ->put(route('admin.vision.item.update', $item->id), [
                'type' => 'mission',
                'content' => 'Misi Kampus Diperbarui',
                'order_position' => 2,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('vision_mission_items', [
            'id' => $item->id,
            'content' => 'Misi Kampus Diperbarui',
            'order_position' => 2,
        ]);

        // 2. Prodi Portal Visi & Misi update (with renamed slug 'pendidikan-agama-islam')
        $this->actingAs($this->dosenPai)
            ->put(route('admin.portal-prodi.update', 'pai'), [
                'name' => 'Pendidikan Agama Islam',
                'head_name' => 'Dr. H. Mulyadi, M.Pd.',
                'vision' => 'Visi PAI Unggul 2030',
                'mission' => "Misi Pertama PAI\nMisi Kedua PAI",
            ])
            ->assertRedirect(route('admin.portal-prodi.edit', 'pai'));

        $this->get('/prodi-pai/visi-misi')
            ->assertStatus(200)
            ->assertSee('Visi PAI Unggul 2030')
            ->assertSee('Misi Pertama PAI')
            ->assertSee('Misi Kedua PAI');

        // 3. Fakultas Portal Visi & Misi update
        $this->actingAs($this->superAdmin)
            ->put(route('admin.portal.update', 'febit'), [
                'title' => 'Fakultas Ekonomi Bisnis dan Tarbiyah (FEBIT)',
                'leader_name' => 'Dr. Hj. Siti Rahmah, M.E.I.',
                'leader_title' => 'Dekan FEBIT',
                'vision' => 'Visi FEBIT Baru',
                'mission' => "Misi FEBIT 1\nMisi FEBIT 2",
            ])
            ->assertRedirect(route('admin.portal.edit', 'febit'));

        $this->get('/fakultas-ebit/visi-misi')
            ->assertStatus(200)
            ->assertSee('Visi FEBIT Baru')
            ->assertSee('Misi FEBIT 1');

        // 4. Master StudyProgram update without slug collision
        $this->actingAs($this->superAdmin)
            ->put(route('admin.study-programs.update', $this->pai->id), [
                'faculty_id' => $this->febit->id,
                'name' => 'Pendidikan Agama Islam',
                'vision' => 'Visi Master PAI',
                'mission' => 'Misi Master PAI',
            ])
            ->assertRedirect(route('admin.study-programs.index'));

        $this->assertDatabaseHas('study_programs', [
            'id' => $this->pai->id,
            'vision' => 'Visi Master PAI',
        ]);
    }

    public function test_all_public_frontend_menu_routes_render_without_errors(): void
    {
        $routes = [
            '/',
            '/sejarah-prodi',
            '/visi-misi',
            '/struktur-organisasi',
            '/profil-dosen',
            '/filosofi-logo',
            '/kurikulum',
            '/cpl',
            '/kalender',
            '/panduan-akademik',
            '/jadwal-kuliah',
            '/penelitian-pengabdian',
            '/pmb',
            '/prestasi-mahasiswa',
            '/gallery-indafa',
            '/informasi/berita',
            '/informasi/pengumuman',
            '/informasi/agenda',
            '/galeri/foto',
            '/galeri/video',
            '/dokumen',
            '/kontak',
            '/unit/ormawa',
            '/fakultas-syariah',
            '/fakultas-syariah/sejarah',
            '/fakultas-syariah/visi-misi',
            '/fakultas-syariah/pimpinan',
            '/fakultas-syariah/akademik/dokumen',
            '/fakultas-syariah/pengumuman',
            '/fakultas-syariah/berita',
            '/fakultas-syariah/kontak',
            '/fakultas-ebit',
            '/fakultas-ebit/sejarah',
            '/fakultas-ebit/visi-misi',
            '/fakultas-ebit/pimpinan',
            '/fakultas-ebit/akademik/dokumen',
            '/fakultas-ebit/pengumuman',
            '/fakultas-ebit/berita',
            '/fakultas-ebit/kontak',
            '/lpm',
            '/lpm/profil/sejarah',
            '/lpm/pengawasan/pedoman',
            '/lpm/penjaminan/kebijakan-mutu',
            '/lpm/pengumuman',
            '/lpm/berita',
            '/lpm/kontak',
            '/lp2m',
            '/lp2m/profil/sejarah',
            '/lp2m/riset/jurnal',
            '/lp2m/pusat/penelitian',
            '/lp2m/layanan/sop',
            '/lp2m/survei/indeks-kepuasan',
            '/lp2m/kontak',
            '/prodi-pai',
            '/prodi-pai/sejarah',
            '/prodi-pai/visi-misi',
            '/prodi-pai/pimpinan',
            '/prodi-pai/dosen',
            '/prodi-pai/akademik/dokumen',
            '/prodi-pai/pengumuman',
            '/prodi-pai/berita',
            '/prodi-pai/kontak',
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertStatus(200);
        }
    }
}
