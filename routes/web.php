<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController;
// use App\Http\Controllers\Admin\FacultyController;
use App\Http\Controllers\Admin\FacultyController as AdminFacultyController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\Admin\LecturerController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\GalleryPhotoController;
use App\Http\Controllers\Admin\PageController as AdminPageController;
use App\Http\Controllers\Admin\BannerController as AdminBannerController;
use App\Http\Controllers\Admin\WebsiteSettingController;
use App\Http\Controllers\Admin\WelcomeMessageController;
use App\Http\Controllers\Admin\AgendaController;
use App\Http\Controllers\Admin\CampusStatisticController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Admin\VisionMissionController;
use App\Http\Controllers\Admin\OrgStructureController;
use App\Http\Controllers\Admin\CurriculumController;
use App\Http\Controllers\Admin\CplController;
use App\Http\Controllers\Admin\AcademicCalendarController;
use App\Http\Controllers\Admin\AcademicGuideController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\PhotoGalleryController;
use App\Http\Controllers\Admin\VideoGalleryController;
use App\Http\Controllers\Admin\AcademicDocumentController;
use App\Http\Controllers\Admin\PortalSettingController;
use App\Http\Controllers\Admin\ProdiSettingController;
use App\Http\Controllers\Admin\UserController;

// Frontend Controllers
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ProfilController;
use App\Http\Controllers\Frontend\AkademikController;
use App\Http\Controllers\Frontend\InformasiController;
use App\Http\Controllers\Frontend\GaleriController;
use App\Http\Controllers\Frontend\DownloadController;

use App\Http\Controllers\Frontend\FacultyController as FrontendFacultyController;
use App\Http\Controllers\Frontend\StudyProgramController as FrontendStudyProgramController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\AnnouncementController as FrontendAnnouncementController;
use App\Http\Controllers\Frontend\GalleryController as FrontendGalleryController;
use App\Http\Controllers\Frontend\PageController as FrontendPageController;
use App\Http\Controllers\Frontend\NewsController as FrontendNewsController;
use App\Http\Controllers\Frontend\UnitController;
use App\Http\Controllers\Frontend\FacultySubWebController;
use App\Http\Controllers\Frontend\ProdiSubWebController;
use App\Http\Controllers\Frontend\LpmSubWebController;
use App\Http\Controllers\Frontend\Lp2mSubWebController;



use Illuminate\Http\Request;



/*
|--------------------------------------------------------------------------
| BERANDA
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| PROFIL
|--------------------------------------------------------------------------
*/
Route::get('/sejarah-prodi', [ProfilController::class, 'sejarah'])->name('frontend.profil.sejarah');
Route::get('/visi-misi', [ProfilController::class, 'visiMisi'])->name('frontend.profil.visi-misi');
Route::get('/struktur-organisasi', [ProfilController::class, 'struktur'])->name('frontend.profil.struktur-organisasi');
Route::get('/profil/filosofi-logo', [AkademikController::class, 'filosofiLogo'])->name('frontend.profil.filosofi-logo');
Route::get('/profil-dosen', [ProfilController::class, 'dosen'])->name('frontend.profil.profil-dosen');

/*
|--------------------------------------------------------------------------
| FAKULTAS SUB-WEBSITE ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('fakultas-{faculty}')->group(function () {
    Route::get('/', [FacultySubWebController::class, 'index'])->name('frontend.fakultas.index');
    Route::get('/sejarah', [FacultySubWebController::class, 'sejarah'])->name('frontend.fakultas.sejarah');
    Route::get('/visi-misi', [FacultySubWebController::class, 'visiMisi'])->name('frontend.fakultas.visi-misi');
    Route::get('/pimpinan', [FacultySubWebController::class, 'pimpinan'])->name('frontend.fakultas.pimpinan');
    Route::get('/akademik/{page}', [FacultySubWebController::class, 'akademik'])->name('frontend.fakultas.akademik');
    Route::get('/pengumuman', [FacultySubWebController::class, 'pengumuman'])->name('frontend.fakultas.pengumuman');
    Route::get('/pengumuman/{slug}', [FacultySubWebController::class, 'detailPengumuman'])->name('frontend.fakultas.pengumuman.detail');
    Route::get('/berita', [FacultySubWebController::class, 'berita'])->name('frontend.fakultas.berita');
    Route::get('/berita/{slug}', [FacultySubWebController::class, 'detailBerita'])->name('frontend.fakultas.berita.detail');
    Route::get('/kontak', [FacultySubWebController::class, 'kontak'])->name('frontend.fakultas.kontak');
});

// Backward compatibility routes for navigation links
Route::get('/fakultas-syariah', function () { return redirect()->route('frontend.fakultas.index', 'syariah'); })->name('frontend.fakultas.syariah');
Route::get('/fakultas-ebit', function () { return redirect()->route('frontend.fakultas.index', 'ebit'); })->name('frontend.fakultas.ebit');

/*
|--------------------------------------------------------------------------
| PRODI SUB-WEBSITE ROUTES
|--------------------------------------------------------------------------
*/
Route::prefix('prodi-{prodi}')->group(function () {
    Route::get('/', [ProdiSubWebController::class, 'index'])->name('frontend.prodi.index');
    Route::get('/sejarah', [ProdiSubWebController::class, 'sejarah'])->name('frontend.prodi.sejarah');
    Route::get('/visi-misi', [ProdiSubWebController::class, 'visiMisi'])->name('frontend.prodi.visi-misi');
    Route::get('/pimpinan', [ProdiSubWebController::class, 'pimpinan'])->name('frontend.prodi.pimpinan');
    Route::get('/dosen', [ProdiSubWebController::class, 'dosen'])->name('frontend.prodi.dosen');
    Route::get('/akademik/{page}', [ProdiSubWebController::class, 'akademik'])->name('frontend.prodi.akademik');
    Route::get('/pengumuman', [ProdiSubWebController::class, 'pengumuman'])->name('frontend.prodi.pengumuman');
    Route::get('/pengumuman/{slug}', [ProdiSubWebController::class, 'detailPengumuman'])->name('frontend.prodi.pengumuman.detail');
    Route::get('/berita', [ProdiSubWebController::class, 'berita'])->name('frontend.prodi.berita');
    Route::get('/berita/{slug}', [ProdiSubWebController::class, 'detailBerita'])->name('frontend.prodi.berita.detail');
    Route::get('/kontak', [ProdiSubWebController::class, 'kontak'])->name('frontend.prodi.kontak');
});

/*
|--------------------------------------------------------------------------
| UNIT & LEMBAGA (LPM & LP2M SUB-WEBSITE ROUTES)
|--------------------------------------------------------------------------
*/
// LPM Sub-Web Routes
Route::prefix('lpm')->group(function () {
    Route::get('/', [LpmSubWebController::class, 'index'])->name('frontend.lpm.index');
    Route::get('/profil/{page?}', [LpmSubWebController::class, 'profil'])->name('frontend.lpm.profil');
    Route::get('/pengawasan/{page?}', [LpmSubWebController::class, 'pengawasan'])->name('frontend.lpm.pengawasan');
    Route::get('/penjaminan/{page?}', [LpmSubWebController::class, 'penjaminan'])->name('frontend.lpm.penjaminan');
    Route::get('/pengumuman', [LpmSubWebController::class, 'pengumuman'])->name('frontend.lpm.pengumuman');
    Route::get('/berita', [LpmSubWebController::class, 'berita'])->name('frontend.lpm.berita');
    Route::get('/kontak', [LpmSubWebController::class, 'kontak'])->name('frontend.lpm.kontak');
});

// LP2M Sub-Web Routes
Route::prefix('lp2m')->group(function () {
    Route::get('/', [Lp2mSubWebController::class, 'index'])->name('frontend.lp2m.index');
    Route::get('/profil/{page?}', [Lp2mSubWebController::class, 'profil'])->name('frontend.lp2m.profil');
    Route::get('/riset/{page?}', [Lp2mSubWebController::class, 'riset'])->name('frontend.lp2m.riset');
    Route::get('/pusat/{page?}', [Lp2mSubWebController::class, 'pusat'])->name('frontend.lp2m.pusat');
    Route::get('/layanan/{page?}', [Lp2mSubWebController::class, 'layanan'])->name('frontend.lp2m.layanan');
    Route::get('/survei/{page?}', [Lp2mSubWebController::class, 'survei'])->name('frontend.lp2m.survei');
    Route::get('/kontak', [Lp2mSubWebController::class, 'kontak'])->name('frontend.lp2m.kontak');
});

// Legacy unit routes for backward compatibility
Route::get('/unit/lpm', function() { return redirect()->route('frontend.lpm.index'); })->name('frontend.unit.lpm');
Route::get('/unit/lp2m', function() { return redirect()->route('frontend.lp2m.index'); })->name('frontend.unit.lp2m');
Route::get('/unit/ormawa', [UnitController::class, 'ormawa'])->name('frontend.unit.ormawa');

/*
|--------------------------------------------------------------------------
| AKADEMIK
|--------------------------------------------------------------------------
*/

Route::get('/kurikulum', [AkademikController::class, 'kurikulum'])->name('frontend.akademik.kurikulum');
Route::get('/cpl', [AkademikController::class, 'cpl'])->name('frontend.akademik.cpl');
Route::get('/kalender', [AkademikController::class, 'kalender'])->name('frontend.akademik.kalender');
Route::get('/panduan-akademik', [AkademikController::class, 'panduan'])->name('frontend.akademik.panduan');
Route::get('/jadwal-kuliah', [AkademikController::class, 'jadwal'])->name('frontend.akademik.jadwal');
Route::get('/filosofi-logo', [AkademikController::class, 'filosofiLogo'])->name('frontend.akademik.filosofi-logo');
Route::get('/penelitian-pengabdian', [AkademikController::class, 'penelitian'])->name('frontend.akademik.penelitian');
Route::get('/pmb', [AkademikController::class, 'pmb'])->name('frontend.akademik.pmb');
Route::get('/prestasi-mahasiswa', [AkademikController::class, 'prestasi'])->name('frontend.akademik.prestasi');
Route::get('/gallery-indafa', [AkademikController::class, 'galleryIndafa'])->name('frontend.akademik.gallery-indafa');



/*
|--------------------------------------------------------------------------
| INFORMASI
|--------------------------------------------------------------------------
*/
Route::get('/informasi/berita', [InformasiController::class, 'berita'])->name('frontend.informasi.berita');
Route::get('/informasi/berita/{slug}', [InformasiController::class, 'detailBerita'])->name('informasi.berita.detail');

Route::get('/informasi/pengumuman', [InformasiController::class, 'pengumuman'])->name('frontend.informasi.pengumuman');
Route::get('/informasi/pengumuman/{slug}', [InformasiController::class, 'detailPengumuman'])->name('frontend.informasi.pengumuman.detail');
Route::get('/informasi/agenda', [InformasiController::class, 'agenda'])->name('frontend.informasi.agenda');



/*
|--------------------------------------------------------------------------
| GALERI
|--------------------------------------------------------------------------
*/


Route::get('/galeri/foto', [GaleriController::class, 'fotoGallery'])->name('frontend.galeri.foto');
Route::get('/galeri/video', [GaleriController::class, 'videoGallery'])->name('frontend.galeri.video');

/*
|--------------------------------------------------------------------------
| DOKUMEN
|--------------------------------------------------------------------------
*/

  Route::get('/dokumen', [DownloadController::class, 'index'])->name('frontend.dokumen.index');


/*
|--------------------------------------------------------------------------
| KONTAK
|--------------------------------------------------------------------------
*/

Route::get('/kontak', [\App\Http\Controllers\Frontend\HubungiKamiController::class, 'index'])->name('frontend.kontak.index');
Route::post('/kontak', [\App\Http\Controllers\Frontend\HubungiKamiController::class, 'storeMessage'])->name('frontend.kontak.store');





/*
|--------------------------------------------------------------------------
| Frontend
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])
    ->name('home');

Route::get('/fakultas/{slug}', [FrontendFacultyController::class, 'show'])
    ->name('faculties.show');

Route::get('/program-studi/{slug}',[FrontendStudyProgramController::class, 'show'])->name('programs.show');
// Route::get('/program-studi/{slug}',[FrontendStudyProgramController::class, 'show'])->name('programs.page.show');

// contact.index redirect ke frontend.kontak.index untuk backward compatibility

Route::get('/pengumuman', [FrontendAnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [FrontendAnnouncementController::class, 'show'])->name('announcements.show');

Route::get('/galeri', [FrontendGalleryController::class, 'index'])->name('gallery.index');
Route::get('/galeri/{slug}', [FrontendGalleryController::class, 'show'])->name('gallery.show');

Route::get('/halaman/{slug}', [FrontendPageController::class, 'show'])->name('page.show');

Route::get('/berita', [FrontendNewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [FrontendNewsController::class, 'show'])->name('news.show');



// Route::get('/', function () {
//     return view('welcome');
// });

/*
|--------------------------------------------------------------------------
| Dashboard Breeze
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return redirect()->route('admin.dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile
|--------------------------------------------------------------------------
*/

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
*/


Route::post('/admin/upload-image', function (Illuminate\Http\Request $request) {
    $uploadError = \App\Support\PublicStorageHelper::validateUploadedFile($request, 'upload', 'Gambar Editor', 10);
    if ($uploadError !== null) {
        return response()->json([
            'error' => ['message' => $uploadError],
        ], 422);
    }

    $validator = Illuminate\Support\Facades\Validator::make(
        $request->all(),
        [
            'upload' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'folder' => 'nullable|in:news,pages,announcements,portals',
        ],
        \App\Support\PublicStorageHelper::validationMessages([
            'upload' => ['label' => 'Gambar Editor', 'max_mb' => 10],
        ])
    );

    if ($validator->fails()) {
        return response()->json([
            'error' => ['message' => $validator->errors()->first('upload')],
        ], 422);
    }

    try {
        $folder = $request->input('folder', 'news');
        if (! in_array($folder, ['news', 'pages', 'announcements', 'portals'], true)) {
            $folder = 'news';
        }

        $path = \App\Support\PublicStorageHelper::storePublic(
            $request->file('upload'),
            $folder,
            'Gambar Editor',
            10
        );

        return response()->json([
            'url' => asset('storage/' . $path),
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'error' => ['message' => $e->getMessage()],
        ], 500);
    }
})->middleware('auth')->name('ckeditor.upload');

Route::prefix('admin')
    ->middleware(['auth'])
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | Dashboard
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');
        Route::get('/dashboard/syariah', [DashboardController::class, 'syariah'])
            ->name('dashboard.syariah');
        Route::get('/dashboard/febit', [DashboardController::class, 'febit'])
            ->name('dashboard.febit');
        Route::get('/dashboard/lpm', [DashboardController::class, 'lpm'])
            ->name('dashboard.lpm');
        Route::get('/dashboard/lp2m', [DashboardController::class, 'lp2m'])
            ->name('dashboard.lp2m');

        /*
        |--------------------------------------------------------------------------
        | Konten Portal Fakultas & Lembaga
        |--------------------------------------------------------------------------
        */
        Route::get('/portal/{portal}', [PortalSettingController::class, 'edit'])
            ->name('portal.edit');
        Route::put('/portal/{portal}', [PortalSettingController::class, 'update'])
            ->name('portal.update');

        /*
        |--------------------------------------------------------------------------
        | Konten Website Program Studi (Prodi) - Tanpa Coding
        |--------------------------------------------------------------------------
        */
        Route::get('/portal-prodi', [ProdiSettingController::class, 'index'])
            ->name('portal-prodi.index');
        Route::get('/portal-prodi/{prodi}', [ProdiSettingController::class, 'edit'])
            ->name('portal-prodi.edit');
        Route::put('/portal-prodi/{prodi}', [ProdiSettingController::class, 'update'])
            ->name('portal-prodi.update');

        /*
        |--------------------------------------------------------------------------
        | Area Khusus Administrator Utama (Super Admin / Rektorat)
        |--------------------------------------------------------------------------
        */
        Route::middleware(['super_admin'])->group(function () {
            Route::resource('users', UserController::class);
            Route::patch('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
            Route::resource('faculties', AdminFacultyController::class);
            Route::resource('study-programs', AdminStudyProgramController::class);
            Route::resource('pages', AdminPageController::class);
            Route::get('pages/edit-by-slug/{slug}', [AdminPageController::class, 'editBySlug'])->name('pages.edit-by-slug');
            Route::get('website-settings', [WebsiteSettingController::class, 'index'])->name('website-settings.index');
            Route::put('website-settings', [WebsiteSettingController::class, 'update'])->name('website-settings.update');
            Route::get('homepage-settings', [WebsiteSettingController::class, 'homepageIndex'])->name('homepage-settings.index');
            Route::put('homepage-settings', [WebsiteSettingController::class, 'homepageUpdate'])->name('homepage-settings.update');
            Route::get('/sambutan', [WelcomeMessageController::class, 'index'])->name('sambutan.index');
            Route::put('/sambutan', [WelcomeMessageController::class, 'update'])->name('sambutan.update');
            Route::get('/statistik', [CampusStatisticController::class, 'index'])->name('statistic.index');
            Route::put('/statistik', [CampusStatisticController::class, 'update'])->name('statistic.update');
        });

        /*
        |--------------------------------------------------------------------------
        | Konten Bersama Dosen, Staf & Fakultas
        |--------------------------------------------------------------------------
        */
        Route::resource('banners', AdminBannerController::class);
        Route::resource('lecturers', LecturerController::class);
        Route::resource('news', AdminNewsController::class);
        // Route::get('/admin/news/{id}', [AdminNewsController::class, 'show'])->name('admin.news.show'); // Duplikat, sudah ada di resource
        Route::resource('announcements', AdminAnnouncementController::class);
        Route::resource('galleries', AdminGalleryController::class);
        Route::post('galleries/{gallery}/photos',[GalleryPhotoController::class, 'store'])->name('galleries.photos.store');
        Route::delete('gallery-photos/{galleryPhoto}',[GalleryPhotoController::class, 'destroy'])->name('gallery-photos.destroy');
        Route::resource('agenda', AgendaController::class);

        // Route Sejarah Prodi
        Route::get('/sejarah', [HistoryController::class, 'index'])->name('history.index');
        Route::post('/sejarah/info', [HistoryController::class, 'updateInfo'])->name('history.info.update');
        Route::post('/sejarah/timeline', [HistoryController::class, 'storeTimeline'])->name('history.timeline.store');
        Route::delete('/sejarah/timeline/{historyTimeline}', [HistoryController::class, 'destroyTimeline'])->name('history.timeline.destroy');


        // Route Visi Misi
        Route::get('/visi-misi', [VisionMissionController::class, 'index'])->name('vision.index');
        Route::post('/visi-misi/vision', [VisionMissionController::class, 'updateVision'])->name('vision.update');
        Route::post('/visi-misi/item', [VisionMissionController::class, 'storeItem'])->name('vision.item.store');
        Route::put('/visi-misi/item/{visionMissionItem}', [VisionMissionController::class, 'updateItem'])->name('vision.item.update');
        Route::delete('/visi-misi/item/{visionMissionItem}', [VisionMissionController::class, 'destroyItem'])->name('vision.item.destroy');

        // Route Struktur Organisasi
        Route::get('/struktur-organisasi', [OrgStructureController::class, 'index'])->name('structure.index');
        Route::post('/struktur-organisasi', [OrgStructureController::class, 'store'])->name('structure.store');
        Route::delete('/struktur-organisasi/{organizationalStructure}', [OrgStructureController::class, 'destroy'])->name('structure.destroy');


            // Route Kurikulum
        Route::get('/kurikulum', [CurriculumController::class, 'index'])->name('curriculum.index');
        Route::post('/kurikulum/info', [CurriculumController::class, 'updateInfo'])->name('curriculum.info.update');
        Route::post('/kurikulum/course', [CurriculumController::class, 'storeCourse'])->name('curriculum.course.store');
        Route::delete('/kurikulum/course/{course}', [CurriculumController::class, 'destroyCourse'])->name('curriculum.course.destroy');

            // Route Capaian Pembelajaran Lulusan (CPL)
        Route::get('/cpl', [CplController::class, 'index'])->name('cpl.index');
        Route::post('/cpl', [CplController::class, 'store'])->name('cpl.store');
        Route::delete('/cpl/{graduateLearningOutcome}', [CplController::class, 'destroy'])->name('cpl.destroy');

        // Route Kalender Akademik
        Route::get('/kalender-akademik', [AcademicCalendarController::class, 'index'])->name('calendar.index');
        Route::post('/kalender-akademik/agenda', [AcademicCalendarController::class, 'storeAgenda'])->name('calendar.agenda.store');
        Route::post('/kalender-akademik/upload-pdf', [AcademicCalendarController::class, 'updatePdf'])->name('calendar.pdf.update');
        Route::delete('/kalender-akademik/agenda/{calendar}', [AcademicCalendarController::class, 'destroyAgenda'])->name('calendar.agenda.destroy');


        Route::get('/panduan-akademik', [AcademicGuideController::class, 'index'])->name('guide.index');
        Route::post('/panduan-akademik/buku', [AcademicGuideController::class, 'storeBook'])->name('guide.book.store');
        Route::delete('/panduan-akademik/buku/{guidebook}', [AcademicGuideController::class, 'destroyBook'])->name('guide.book.destroy');

        Route::post('/panduan-akademik/prosedur', [AcademicGuideController::class, 'storeStep'])->name('guide.step.store');
        Route::delete('/panduan-akademik/prosedur/{procedureStep}', [AcademicGuideController::class, 'destroyStep'])->name('guide.step.destroy');

        Route::get('/jadwal-akademik', [ScheduleController::class, 'index'])->name('schedule.index');

        Route::post('/jadwal-akademik/kuliah', [ScheduleController::class, 'storeCourse'])->name('schedule.course.store');
        Route::delete('/jadwal-akademik/kuliah/{course}', [ScheduleController::class, 'destroyCourse'])->name('schedule.course.destroy');

        Route::post('/jadwal-akademik/ujian', [ScheduleController::class, 'storeExam'])->name('schedule.exam.store');
        Route::delete('/jadwal-akademik/ujian/{exam}', [ScheduleController::class, 'destroyExam'])->name('schedule.exam.destroy');

        Route::post('/jadwal-akademik/sidang', [ScheduleController::class, 'storeDefense'])->name('schedule.defense.store');
        Route::delete('/jadwal-akademik/sidang/{defense}', [ScheduleController::class, 'destroyDefense'])->name('schedule.defense.destroy');

        Route::get('/galeri/foto', [PhotoGalleryController::class, 'index'])->name('photo.index');
        Route::post('/galeri/foto', [PhotoGalleryController::class, 'store'])->name('gallery.photo.store');
        Route::delete('/galeri/foto/{photo}', [PhotoGalleryController::class, 'destroy'])->name('gallery.photo.destroy');

        Route::get('/galeri/video', [VideoGalleryController::class, 'index'])->name('video.index');
        Route::post('/galeri/video', [VideoGalleryController::class, 'store'])->name('gallery.video.store');
        Route::delete('/galeri/video/{video}', [VideoGalleryController::class, 'destroy'])->name('gallery.video.destroy');

        Route::get('/dokumen', [AcademicDocumentController::class, 'index'])->name('document.index');
        Route::post('/dokumen', [AcademicDocumentController::class, 'store'])->name('document.store');
        Route::put('/dokumen/{document}', [AcademicDocumentController::class, 'update'])->name('document.update');
        Route::delete('/dokumen/{document}', [AcademicDocumentController::class, 'destroy'])->name('document.destroy');
    });

// Fallback Route untuk Berkas Storage Publik jika Symlink Hosting Mengalami Kendala
Route::get('/storage/{path}', function (Illuminate\Http\Request $request, $path) {
    $cleanPath = ltrim(str_replace('\\', '/', $path), '/');
    if ($cleanPath === '' || str_contains($cleanPath, '..')) {
        abort(404);
    }

    $fullPath = storage_path('app/public/' . $cleanPath);
    if (!is_file($fullPath)) {
        $mirrorPath = public_path('storage/' . $cleanPath);
        if (is_file($mirrorPath)) {
            $fullPath = $mirrorPath;
        } else {
            abort(404);
        }
    }

    $mime = mime_content_type($fullPath) ?: 'application/octet-stream';
    $response = response()->file($fullPath, [
        'Content-Type' => $mime,
        'Cache-Control' => 'public, max-age=2592000',
    ]);
    $response->setAutoEtag();
    $response->setAutoLastModified();
    $response->isNotModified($request);

    return $response;
})->where('path', '.*');

// Helper Route Pembersih Cache & Storage Link Hosting
Route::get('/clear-cache', function () {
    $log = [];

    // 1. Bersihkan seluruh cache
    try {
        \Illuminate\Support\Facades\Artisan::call('optimize:clear');
        $log[] = 'Cache aplikasi & view berhasil dibersihkan.';
    } catch (\Throwable $e) {
        $log[] = 'Cache clear: ' . $e->getMessage();
    }

    // 2. Perbaiki symbolic link storage jika bermasalah / folder statis
    try {
        $storageLink = public_path('storage');
        if (file_exists($storageLink) || is_link($storageLink)) {
            if (is_link($storageLink)) {
                @unlink($storageLink);
            } elseif (is_dir($storageLink)) {
                \Illuminate\Support\Facades\File::copyDirectory($storageLink, storage_path('app/public'));
                \Illuminate\Support\Facades\File::deleteDirectory($storageLink);
            }
        }
        \Illuminate\Support\Facades\Artisan::call('storage:link');
        $log[] = 'Symlink public/storage berhasil dihubungkan ulang ke storage/app/public.';
    } catch (\Throwable $e) {
        $log[] = 'Catatan storage link: ' . $e->getMessage();
    }

    // 3. Jalankan migrasi database
    try {
        \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
        $log[] = 'Migrasi database berhasil dijalankan.';
    } catch (\Throwable $e) {
        $log[] = 'Catatan migrasi: ' . $e->getMessage();
    }

    // 4. Diagnostik penyimpanan publik (upload gambar/berita/banner)
    $storageDirs = ['news', 'banners', 'pages', 'gallery', 'photos'];
    $storageReady = \App\Support\PublicStorageHelper::ensureStorageReady($storageDirs);
    $writeProbe = storage_path('app/public/storage-write-probe.txt');
    $writeOk = false;
    try {
        if (@file_put_contents($writeProbe, 'ok') !== false) {
            $writeOk = true;
            @unlink($writeProbe);
        }
    } catch (\Throwable $e) {
        $writeOk = false;
    }

    // 5. Diagnostik data berita terbaru & limit upload
    $latestNews = \App\Models\News::latest()->take(6)->get(['id', 'title', 'slug', 'thumbnail', 'status', 'created_at'])->map(function($n) {
        return [
            'id' => $n->id,
            'title' => $n->title,
            'slug' => $n->slug,
            'thumbnail' => $n->thumbnail,
            'thumbnail_url' => $n->thumbnail_url,
            'storage_exists' => $n->thumbnail ? file_exists(storage_path('app/public/' . $n->thumbnail)) : false,
            'public_exists' => $n->thumbnail ? file_exists(public_path('storage/' . $n->thumbnail)) : false,
        ];
    });

    return response()->json([
        'status' => 'success',
        'message' => 'Sistem berhasil di-refresh, symlink storage dihubungkan, dan database dimigrasi!',
        'logs' => $log,
        'storage' => [
            'root' => $storageReady['path'],
            'exists' => $storageReady['exists'],
            'writable' => $storageReady['writable'],
            'write_test' => $writeOk ? 'BERHASIL' : 'GAGAL',
            'public_storage_is_symlink' => is_link(public_path('storage')),
            'public_storage_exists' => file_exists(public_path('storage')),
            'disk_root' => \Illuminate\Support\Facades\Storage::disk('public')->path(''),
        ],
        'php_limits' => [
            'upload_max_filesize' => ini_get('upload_max_filesize'),
            'post_max_size' => ini_get('post_max_size'),
            'memory_limit' => ini_get('memory_limit'),
        ],
        'latest_news' => $latestNews,
    ]);
});

require __DIR__.'/auth.php';
