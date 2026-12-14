<?php

namespace Tests\Feature;

use App\Models\AcademicGuidebook;
use App\Models\AcademicSetting;
use App\Models\Agenda;
use App\Models\Banner;
use App\Models\Faculty;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Models\HistoryInfo;
use App\Models\Lecturer;
use App\Models\News;
use App\Models\OrganizationalStructure;
use App\Models\Page;
use App\Models\PhotoGallery;
use App\Models\StudyProgram;
use App\Models\User;
use App\Models\WebsiteSetting;
use App\Models\WelcomeMessage;
use App\Support\PublicStorageHelper;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class AdminUploadsAndProdiTest extends TestCase
{
    use RefreshDatabase;

    /** @var array<int, string> */
    private array $cleanupPublicPaths = [];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RoleSeeder::class);
        WebsiteSetting::firstOrCreate(['id' => 1], ['site_name' => 'IAI Darul Falah']);
    }

    protected function tearDown(): void
    {
        foreach ($this->cleanupPublicPaths as $path) {
            PublicStorageHelper::deletePublic($path);
        }

        parent::tearDown();
    }

    private function makeSuperAdmin(): User
    {
        $user = User::factory()->create([
            'name' => 'Super Admin Test',
            'email' => 'superadmin.test@kampus.com',
            'password' => Hash::make('password'),
            'role' => 'Super Admin',
            'allowed_portals' => ['*'],
            'allowed_prodis' => ['*'],
            'is_active' => true,
        ]);
        $user->syncRoles(['Super Admin']);

        return $user;
    }

    private function makeProdiAdmin(string $prodiCode, string $facultyCode): User
    {
        $user = User::factory()->create([
            'name' => 'Admin Prodi ' . strtoupper($prodiCode),
            'email' => "admin.{$prodiCode}.test@kampus.com",
            'password' => Hash::make('password'),
            'role' => 'Dosen Prodi',
            'faculty_code' => $facultyCode,
            'prodi_code' => $prodiCode,
            'allowed_portals' => [$facultyCode],
            'allowed_prodis' => [$prodiCode],
            'is_active' => true,
        ]);
        $user->syncRoles(['Dosen Prodi']);

        return $user;
    }

    private function trackMirrorCleanup(?string $path): void
    {
        if (!empty($path)) {
            $this->cleanupPublicPaths[] = $path;
        }
    }

    public function test_login_form_uses_relative_action_and_redirects_hki_and_pai_admins_cleanly(): void
    {
        $loginPage = $this->get('/login');
        $loginPage->assertOk();
        $loginPage->assertSee('action="/login"', false);

        $hkiAdmin = $this->makeProdiAdmin('hki', 'syariah');
        $paiAdmin = $this->makeProdiAdmin('pai', 'febit');

        $hkiLogin = $this->post('/login', [
            'email' => $hkiAdmin->email,
            'password' => 'password',
            'login_scope' => 'prodi:hki',
        ]);
        $hkiLogin->assertRedirect('/admin/portal-prodi/hki');

        $hkiEdit = $this->actingAs($hkiAdmin)->get('/admin/portal-prodi/hki');
        $hkiEdit->assertOk();
        $hkiEdit->assertSee('Upload Berita HKI');

        $this->actingAs($hkiAdmin)->get('/admin/dashboard')
            ->assertRedirect(route('admin.portal-prodi.edit', 'hki'));

        $this->actingAs($hkiAdmin)->get('/login')
            ->assertRedirect('/admin/dashboard');

        $this->post('/logout')->assertRedirect('/');

        $paiLogin = $this->post('/login', [
            'email' => $paiAdmin->email,
            'password' => 'password',
        ]);
        $paiLogin->assertRedirect('/admin/portal-prodi/pai');

        $paiEdit = $this->actingAs($paiAdmin)->get('/admin/portal-prodi/pai');
        $paiEdit->assertOk();
        $paiEdit->assertSee('Upload Berita PAI');

        $this->actingAs($paiAdmin)->get('/admin/dashboard')
            ->assertRedirect(route('admin.portal-prodi.edit', 'pai'));

        // Every prodi portal page renders cleanly without missing config keys
        $superAdmin = $this->makeSuperAdmin();
        foreach (['hki', 'hes', 'mbs', 'ekos', 'pai'] as $prodiCode) {
            $res = $this->actingAs($superAdmin)->get(route('admin.portal-prodi.edit', $prodiCode));
            $res->assertOk();
            $res->assertSee('Upload Berita ' . strtoupper($prodiCode));
        }

        // Faculty and unit portals render cleanly too
        foreach (['febit', 'syariah', 'lpm', 'lp2m'] as $portalCode) {
            $this->actingAs($superAdmin)->get(route('admin.portal.edit', $portalCode))->assertOk();
        }

        // Graceful recovery when CSRF token expires (419 TokenMismatchException on POST /login)
        $handler = app(\Illuminate\Contracts\Debug\ExceptionHandler::class);
        $staleLoginReq = \Illuminate\Http\Request::create('/login', 'POST', [
            'email' => $hkiAdmin->email,
            'login_scope' => 'prodi:hki',
        ]);
        $staleLoginReq->setLaravelSession(app('session.store'));
        $recovered = $handler->render(
            $staleLoginReq,
            new \Symfony\Component\HttpKernel\Exception\HttpException(419, 'CSRF token mismatch.')
        );
        $this->assertSame(302, $recovered->getStatusCode());
        $this->assertStringEndsWith('/login', $recovered->headers->get('Location'));
    }

    public function test_all_registered_route_controllers_and_admin_views_exist(): void
    {
        $routes = app('router')->getRoutes();

        foreach ($routes as $route) {
            $action = $route->getAction();
            if (!isset($action['controller'])) {
                continue;
            }

            $ctrl = $action['controller'];
            if (str_contains($ctrl, '@')) {
                [$class, $method] = explode('@', $ctrl);
                $this->assertTrue(class_exists($class), "Missing controller class {$class}");
                $this->assertTrue(method_exists($class, $method), "Missing controller method {$class}@{$method}");
            }
        }

        $this->assertTrue(View::exists('admin.galleries.edit'));
        $this->assertTrue(View::exists('admin.partials.ckeditor-upload'));

        $admin = $this->makeSuperAdmin();
        $faculty = Faculty::create(['name' => 'Fakultas Test', 'slug' => 'fakultas-test', 'is_active' => true]);
        $prodi = StudyProgram::create(['faculty_id' => $faculty->id, 'name' => 'Prodi Test', 'slug' => 'prodi-test']);
        $lecturer = Lecturer::create(['faculty_id' => $faculty->id, 'study_program_id' => $prodi->id, 'name' => 'Dosen Test', 'is_active' => true]);
        $agenda = Agenda::create(['title' => 'Agenda Test', 'event_date' => now()->toDateString(), 'start_time' => '08:00', 'location' => 'Aula', 'tag' => 'Seminar']);

        $this->actingAs($admin)->get(route('admin.users.show', $admin))->assertRedirect(route('admin.users.edit', $admin));
        $this->actingAs($admin)->get(route('admin.faculties.show', $faculty))->assertRedirect(route('admin.faculties.edit', $faculty));
        $this->actingAs($admin)->get(route('admin.study-programs.show', $prodi))->assertRedirect(route('admin.study-programs.edit', $prodi));
        $this->actingAs($admin)->get(route('admin.lecturers.show', $lecturer))->assertRedirect(route('admin.lecturers.edit', $lecturer));
        $this->actingAs($admin)->get(route('admin.agenda.show', $agenda))->assertRedirect(route('admin.agenda.edit', $agenda));
    }

    public function test_prodi_pai_can_save_mission_long_content_and_upload_all_images(): void
    {
        Storage::fake('public');

        $febit = Faculty::firstOrCreate(
            ['slug' => 'fakultas-tarbiyah'],
            [
                'name' => 'Fakultas Ekonomi Bisnis dan Tarbiyah (FEBIT)',
                'is_active' => true,
            ]
        );
        $pai = StudyProgram::firstOrCreate(
            ['slug' => 'pendidikan-agama'],
            [
                'faculty_id' => $febit->id,
                'name' => 'Pendidikan Agama Islam',
                'degree' => 'S1',
                'accreditation' => 'B',
            ]
        );
        $paiAdmin = $this->makeProdiAdmin('pai', 'febit');

        $longContent = '<p>' . str_repeat('Konten lengkap profil Prodi PAI bermutu unggul. ', 1500) . '</p>';

        $response = $this->actingAs($paiAdmin)->put(route('admin.portal-prodi.update', 'pai'), [
            'name' => 'Pendidikan Agama Islam',
            'degree' => 'S1',
            'graduate_degree' => 'S.Pd.',
            'accreditation' => 'Baik Sekali',
            'tagline' => 'Pendidik PAI Profesional',
            'head_name' => 'Dr. Mulyadi, M.Pd.',
            'head_title' => 'Ketua Program Studi PAI',
            'head_quote' => 'Menuju pendidikan unggul.',
            'secretary_name' => 'Ustadz Hasan, M.Pd.I.',
            'description' => 'Sejarah panjang prodi PAI.',
            'vision' => 'Visi PAI Unggul Nasional',
            'mission' => "Misi Pertama PAI\nMisi Kedua PAI Terpercaya",
            'office_address' => 'Gedung FEBIT Lt 1',
            'email' => 'pai@iaidafa.ac.id',
            'whatsapp' => '+62812000000',
            'content' => $longContent,
            'hero_image' => UploadedFile::fake()->image('hero.jpg', 1200, 600),
            'head_photo' => UploadedFile::fake()->image('head.png', 500, 500),
            'secretary_photo' => UploadedFile::fake()->image('sec.webp', 500, 500),
            'history_image' => UploadedFile::fake()->image('history.jpg', 900, 600),
        ]);

        $response->assertRedirect(route('admin.portal-prodi.edit', 'pai'));
        $response->assertSessionHasNoErrors();

        $page = Page::where('slug', 'portal-prodi-pai')->firstOrFail();
        $stored = json_decode($page->excerpt, true);

        $this->assertSame("Misi Pertama PAI\nMisi Kedua PAI Terpercaya", $stored['mission']);
        $this->assertSame($longContent, $page->content);
        $this->assertNotEmpty($page->featured_image);
        $this->assertNotEmpty($stored['head_photo']);
        $this->assertNotEmpty($stored['secretary_photo']);
        $this->assertNotEmpty($stored['history_image']);

        foreach ([$page->featured_image, $stored['head_photo'], $stored['secretary_photo'], $stored['history_image']] as $filePath) {
            Storage::disk('public')->assertExists($filePath);
            $this->trackMirrorCleanup($filePath);
            if (!is_link(public_path('storage'))) {
                $this->assertFileExists(public_path('storage/' . $filePath));
            }
        }

        $pai->refresh();
        $this->assertSame("Misi Pertama PAI\nMisi Kedua PAI Terpercaya", $pai->mission);

        $this->get(route('frontend.prodi.visi-misi', 'pai'))
            ->assertOk()
            ->assertSee('Misi Pertama PAI')
            ->assertSee('Misi Kedua PAI Terpercaya');
    }

    public function test_ckeditor_and_prodi_pai_news_upload_workflows(): void
    {
        Storage::fake('public');

        $febit = Faculty::firstOrCreate(
            ['slug' => 'fakultas-tarbiyah'],
            [
                'name' => 'Fakultas Ekonomi Bisnis dan Tarbiyah (FEBIT)',
                'is_active' => true,
            ]
        );
        $pai = StudyProgram::firstOrCreate(
            ['slug' => 'pendidikan-agama'],
            [
                'faculty_id' => $febit->id,
                'name' => 'Pendidikan Agama Islam',
            ]
        );
        $paiAdmin = $this->makeProdiAdmin('pai', 'febit');

        $this->post('/admin/upload-image', [
            'upload' => UploadedFile::fake()->image('guest.png'),
        ])->assertRedirect('/login');

        $invalidCk = $this->actingAs($paiAdmin)->postJson(route('ckeditor.upload'), [
            'upload' => UploadedFile::fake()->create('script.txt', 10, 'text/plain'),
        ]);
        $invalidCk->assertStatus(422)->assertJsonStructure(['error' => ['message']]);

        $validCk = $this->actingAs($paiAdmin)->postJson(route('ckeditor.upload'), [
            'upload' => UploadedFile::fake()->image('inline-news.png', 800, 600),
            'folder' => 'news',
        ]);
        $validCk->assertOk()->assertJsonStructure(['url']);
        $ckRel = ltrim(str_replace(asset('storage') . '/', '', $validCk->json('url')), '/');
        Storage::disk('public')->assertExists($ckRel);
        $this->trackMirrorCleanup($ckRel);

        $createRes = $this->actingAs($paiAdmin)->get(route('admin.news.create', ['prodi' => 'pai']));
        $createRes->assertOk();

        $storeRes = $this->actingAs($paiAdmin)->post(route('admin.news.store'), [
            'faculty_id' => $febit->id,
            'study_program_id' => $pai->id,
            'title' => 'Berita Kegiatan Prodi PAI',
            'thumbnail' => UploadedFile::fake()->image('thumb-pai.jpg', 800, 500),
            'content' => '<p>Konten berita kegiatan PAI.</p>',
            'status' => 'publish',
        ]);
        $storeRes->assertRedirect(route('admin.news.index'));
        $storeRes->assertSessionHasNoErrors();

        $news = News::where('title', 'Berita Kegiatan Prodi PAI')->firstOrFail();
        $firstThumb = $news->thumbnail;
        Storage::disk('public')->assertExists($firstThumb);
        $this->trackMirrorCleanup($firstThumb);

        $updateRes = $this->actingAs($paiAdmin)->put(route('admin.news.update', $news), [
            'faculty_id' => $febit->id,
            'study_program_id' => $pai->id,
            'title' => 'Berita Kegiatan Prodi PAI Diperbarui',
            'thumbnail' => UploadedFile::fake()->image('thumb-pai-v2.webp', 800, 500),
            'content' => '<p>Konten berita update.</p>',
            'status' => 'publish',
        ]);
        $updateRes->assertRedirect(route('admin.news.index'));

        $news->refresh();
        $this->assertNotEquals($firstThumb, $news->thumbnail);
        Storage::disk('public')->assertMissing($firstThumb);
        Storage::disk('public')->assertExists($news->thumbnail);
        $this->trackMirrorCleanup($news->thumbnail);

        $this->actingAs($paiAdmin)->delete(route('admin.news.destroy', $news))
            ->assertRedirect();
        Storage::disk('public')->assertMissing($news->thumbnail);
    }

    public function test_all_other_admin_upload_and_settings_endpoints_work(): void
    {
        Storage::fake('public');
        $admin = $this->makeSuperAdmin();

        // 1. Faculties (with webp & duplicate slug uniqueness)
        $this->actingAs($admin)->post(route('admin.faculties.store'), [
            'name' => 'Fakultas Dakwah',
            'dean' => 'Dr. Ahmad',
            'logo' => UploadedFile::fake()->image('fac.webp', 400, 400),
        ])->assertRedirect(route('admin.faculties.index'))->assertSessionHasNoErrors();

        $faculty = Faculty::where('name', 'Fakultas Dakwah')->firstOrFail();
        Storage::disk('public')->assertExists($faculty->logo);
        $this->trackMirrorCleanup($faculty->logo);

        // Duplicate faculty name creates unique slug cleanly
        $this->actingAs($admin)->post(route('admin.faculties.store'), [
            'name' => 'Fakultas Dakwah',
        ])->assertRedirect(route('admin.faculties.index'))->assertSessionHasNoErrors();

        // 2. Study Programs
        $this->actingAs($admin)->post(route('admin.study-programs.store'), [
            'faculty_id' => $faculty->id,
            'name' => 'Komunikasi Penyiaran Islam',
            'logo' => UploadedFile::fake()->image('kpi.png', 400, 400),
        ])->assertRedirect(route('admin.study-programs.index'))->assertSessionHasNoErrors();
        $studyProgram = StudyProgram::where('name', 'Komunikasi Penyiaran Islam')->firstOrFail();
        Storage::disk('public')->assertExists($studyProgram->logo);
        $this->trackMirrorCleanup($studyProgram->logo);

        // 3. Lecturers (including webp support matching form hint)
        $this->actingAs($admin)->post(route('admin.lecturers.store'), [
            'faculty_id' => $faculty->id,
            'study_program_id' => $studyProgram->id,
            'name' => 'Ustadz Budi',
            'photo' => UploadedFile::fake()->image('budi.webp', 400, 400),
        ])->assertRedirect(route('admin.lecturers.index'))->assertSessionHasNoErrors();
        $lecturer = Lecturer::where('name', 'Ustadz Budi')->firstOrFail();
        Storage::disk('public')->assertExists($lecturer->photo);
        $this->trackMirrorCleanup($lecturer->photo);

        // 4. Banners
        $this->actingAs($admin)->post(route('admin.banners.store'), [
            'title' => 'Banner Utama',
            'image' => UploadedFile::fake()->image('banner.jpg', 1400, 600),
            'status' => 'publish',
            'is_active' => 1,
            'sort_order' => 1,
        ])->assertRedirect(route('admin.banners.index'))->assertSessionHasNoErrors();
        $banner = Banner::where('title', 'Banner Utama')->firstOrFail();
        Storage::disk('public')->assertExists($banner->image);
        $this->trackMirrorCleanup($banner->image);

        // 5. Pages
        $this->actingAs($admin)->post(route('admin.pages.store'), [
            'title' => 'Halaman Statis Test',
            'content' => '<p>Isi halaman statis</p>',
            'featured_image' => UploadedFile::fake()->image('page.png', 800, 400),
            'status' => 'publish',
        ])->assertRedirect(route('admin.pages.index'))->assertSessionHasNoErrors();
        $page = Page::where('title', 'Halaman Statis Test')->firstOrFail();
        Storage::disk('public')->assertExists($page->featured_image);
        $this->trackMirrorCleanup($page->featured_image);

        // 6. Galleries (edit view + multi-file upload)
        $this->actingAs($admin)->post(route('admin.galleries.store'), [
            'title' => 'Album Kegiatan Kampus',
            'cover_image' => UploadedFile::fake()->image('album-cover.jpg', 800, 600),
            'status' => 'publish',
        ])->assertRedirect(route('admin.galleries.index'))->assertSessionHasNoErrors();
        $gallery = Gallery::where('title', 'Album Kegiatan Kampus')->firstOrFail();
        Storage::disk('public')->assertExists($gallery->cover_image);
        $this->trackMirrorCleanup($gallery->cover_image);

        $this->actingAs($admin)->get(route('admin.galleries.edit', $gallery))->assertOk();

        $this->actingAs($admin)->post(route('admin.galleries.photos.store', $gallery), [
            'images' => [
                UploadedFile::fake()->image('foto1.jpg', 800, 600),
                UploadedFile::fake()->image('foto2.png', 800, 600),
            ],
        ])->assertRedirect();
        $this->assertSame(2, GalleryPhoto::where('gallery_id', $gallery->id)->count());
        foreach (GalleryPhoto::where('gallery_id', $gallery->id)->get() as $gp) {
            Storage::disk('public')->assertExists($gp->image);
            $this->trackMirrorCleanup($gp->image);
        }

        // 7. Photo Gallery (custom free-text category now supported cleanly)
        $this->actingAs($admin)->post(route('admin.gallery.photo.store'), [
            'title' => 'Kegiatan Mahasiswa Baru',
            'category' => 'Praktik Lapangan & KKN',
            'activity_date' => '2026-12-01',
            'image' => UploadedFile::fake()->image('doc-photo.jpg', 800, 600),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $photoGallery = PhotoGallery::where('title', 'Kegiatan Mahasiswa Baru')->firstOrFail();
        Storage::disk('public')->assertExists($photoGallery->image_path);
        $this->trackMirrorCleanup($photoGallery->image_path);

        // 8. Academic Calendar PDF
        $this->actingAs($admin)->post(route('admin.calendar.pdf.update'), [
            'pdf_file' => UploadedFile::fake()->create('kalender.pdf', 512, 'application/pdf'),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $calendarSetting = AcademicSetting::firstOrFail();
        Storage::disk('public')->assertExists($calendarSetting->pdf_file_path);
        $this->trackMirrorCleanup($calendarSetting->pdf_file_path);

        // 9. Academic Guidebook PDF
        $this->actingAs($admin)->post(route('admin.guide.book.store'), [
            'title' => 'Pedoman Akademik 2026',
            'badge_text' => 'WAJIB',
            'badge_class' => 'bg-success',
            'icon_class' => 'bi-file-earmark-pdf',
            'icon_wrapper_class' => 'bg-light',
            'description' => 'Panduan lengkap.',
            'pdf_file' => UploadedFile::fake()->create('pedoman.pdf', 512, 'application/pdf'),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $book = AcademicGuidebook::where('title', 'Pedoman Akademik 2026')->firstOrFail();
        Storage::disk('public')->assertExists($book->file_path);
        $this->trackMirrorCleanup($book->file_path);

        // 10. History
        $this->actingAs($admin)->post(route('admin.history.info.update'), [
            'title' => 'Sejarah Kampus',
            'text_1' => 'Berdiri kokoh sejak lama.',
            'image' => UploadedFile::fake()->image('sejarah.jpg', 800, 500),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $history = HistoryInfo::firstOrFail();
        Storage::disk('public')->assertExists($history->image);
        $this->trackMirrorCleanup($history->image);

        // 11. Org Structure
        $this->actingAs($admin)->post(route('admin.structure.store'), [
            'category' => 'management',
            'role' => 'Rektor',
            'name' => 'Prof. Dr. H. Fulan',
            'order_position' => 1,
            'photo' => UploadedFile::fake()->image('rektor.jpg', 500, 500),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $org = OrganizationalStructure::where('name', 'Prof. Dr. H. Fulan')->firstOrFail();
        Storage::disk('public')->assertExists($org->photo);
        $this->trackMirrorCleanup($org->photo);

        // 12. Welcome Message
        $this->actingAs($admin)->put(route('admin.sambutan.update'), [
            'kaprodi_name' => 'Dr. Ketua',
            'kaprodi_title' => 'Rektor',
            'quote' => 'Ilmu dan Iman',
            'welcome_text_1' => 'Selamat datang di kampus.',
            'kaprodi_image' => UploadedFile::fake()->image('sambutan.png', 500, 500),
        ])->assertRedirect(route('admin.sambutan.index'))->assertSessionHasNoErrors();
        $welcome = WelcomeMessage::firstOrFail();
        Storage::disk('public')->assertExists($welcome->kaprodi_image);
        $this->trackMirrorCleanup($welcome->kaprodi_image);

        // 13. Portal Setting (FEBIT)
        $this->actingAs($admin)->put(route('admin.portal.update', 'febit'), [
            'title' => 'Portal FEBIT',
            'leader_name' => 'Dr. Siti',
            'leader_title' => 'Dekan FEBIT',
            'featured_image' => UploadedFile::fake()->image('febit-banner.jpg', 1200, 500),
            'leader_image' => UploadedFile::fake()->image('febit-dekan.png', 500, 500),
        ])->assertRedirect(route('admin.portal.edit', 'febit'))->assertSessionHasNoErrors();
        $portalPage = Page::where('slug', 'fakultas-ebit')->firstOrFail();
        $portalStored = json_decode($portalPage->excerpt, true);
        Storage::disk('public')->assertExists($portalPage->featured_image);
        Storage::disk('public')->assertExists($portalStored['leader_image']);
        $this->trackMirrorCleanup($portalPage->featured_image);
        $this->trackMirrorCleanup($portalStored['leader_image']);

        // 14. Website Settings + Homepage Settings (without site_name)
        $this->actingAs($admin)->put(route('admin.website-settings.update'), [
            'site_name' => 'IAI Darul Falah',
            'logo' => UploadedFile::fake()->image('logo.png', 400, 400),
            'favicon' => UploadedFile::fake()->image('favicon.png', 64, 64),
        ])->assertRedirect(route('admin.website-settings.index'))->assertSessionHasNoErrors();
        $setting = WebsiteSetting::firstOrFail();
        Storage::disk('public')->assertExists($setting->logo);
        Storage::disk('public')->assertExists($setting->favicon);
        $this->trackMirrorCleanup($setting->logo);
        $this->trackMirrorCleanup($setting->favicon);

        $this->actingAs($admin)->put(route('admin.homepage-settings.update'), [
            'cta_pmb_title' => 'Ayo Daftar Mahasiswa Baru 2026',
            'cta_pmb_text' => 'Segera bergabung bersama kami.',
            'cta_pmb_link_register' => 'https://pmb.indafa.my.id',
            'cta_pmb_link_info' => '/pmb',
        ])->assertRedirect(route('admin.homepage-settings.index'))->assertSessionHasNoErrors();

        $setting->refresh();
        $this->assertSame('Ayo Daftar Mahasiswa Baru 2026', $setting->cta_pmb_title);
    }

    public function test_all_admin_index_and_create_routes_render_cleanly(): void
    {
        $admin = $this->makeSuperAdmin();

        $routeNames = [
            'admin.dashboard',
            'admin.dashboard.syariah',
            'admin.dashboard.febit',
            'admin.dashboard.lpm',
            'admin.dashboard.lp2m',
            'admin.portal-prodi.index',
            'admin.users.index',
            'admin.users.create',
            'admin.faculties.index',
            'admin.faculties.create',
            'admin.study-programs.index',
            'admin.study-programs.create',
            'admin.pages.index',
            'admin.pages.create',
            'admin.banners.index',
            'admin.banners.create',
            'admin.website-settings.index',
            'admin.homepage-settings.index',
            'admin.sambutan.index',
            'admin.statistic.index',
            'admin.lecturers.index',
            'admin.lecturers.create',
            'admin.news.index',
            'admin.news.create',
            'admin.announcements.index',
            'admin.announcements.create',
            'admin.galleries.index',
            'admin.galleries.create',
            'admin.agenda.index',
            'admin.agenda.create',
            'admin.history.index',
            'admin.vision.index',
            'admin.structure.index',
            'admin.curriculum.index',
            'admin.cpl.index',
            'admin.calendar.index',
            'admin.guide.index',
            'admin.schedule.index',
            'admin.photo.index',
            'admin.video.index',
            'admin.document.index',
        ];

        foreach ($routeNames as $routeName) {
            $res = $this->actingAs($admin)->get(route($routeName));
            $res->assertOk();
        }
    }
}
