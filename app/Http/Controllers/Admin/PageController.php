<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePageRequest;
use App\Http\Requests\UpdatePageRequest;
use App\Models\Faculty;
use App\Models\Page;
use App\Models\StudyProgram;
use App\Support\PublicStorageHelper;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $pages = Page::with([
                'faculty',
                'studyProgram'
            ])
            ->latest()
            ->paginate(10);

        return view(
            'admin.pages.index',
            compact('pages')
        );
    }

    public function create()
    {
        $faculties = Faculty::orderBy('name')->get();
        $studyPrograms = StudyProgram::orderBy('name')->get();

        return view(
            'admin.pages.create',
            compact(
                'faculties',
                'studyPrograms'
            )
        );
    }

    public function store(StorePageRequest $request)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'featured_image', 'Gambar Utama Halaman', 10)) {
            return back()->withInput()->withErrors(['featured_image' => $err]);
        }

        $validated = $request->validated();

        // slug otomatis
        $validated['slug'] =
            Str::slug($validated['title']) . '-' . time();

        // upload featured image
        if ($request->hasFile('featured_image')) {
            try {
                $validated['featured_image'] = PublicStorageHelper::storePublic(
                    $request->file('featured_image'),
                    'pages',
                    'Gambar Utama Halaman',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['featured_image' => $e->getMessage()]);
            }
        }

        Page::create($validated);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil ditambahkan');
    }

    public function show(Page $page)
    {
        return view(
            'admin.pages.show',
            compact('page')
        );
    }

    public function edit(Page $page)
    {
        $faculties = Faculty::orderBy('name')->get();
        $studyPrograms = StudyProgram::orderBy('name')->get();

        return view(
            'admin.pages.edit',
            compact(
                'page',
                'faculties',
                'studyPrograms'
            )
        );
    }

    public function update(UpdatePageRequest $request, Page $page)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'featured_image', 'Gambar Utama Halaman', 10)) {
            return back()->withInput()->withErrors(['featured_image' => $err]);
        }

        $validated = $request->validated();

        // slug jika judul berubah
        if ($page->title !== $validated['title']) {
            $validated['slug'] =
                Str::slug($validated['title']) . '-' . time();
        }

        // update featured image
        if ($request->hasFile('featured_image')) {
            try {
                $validated['featured_image'] = PublicStorageHelper::replacePublic(
                    $request->file('featured_image'),
                    'pages',
                    $page->featured_image,
                    'Gambar Utama Halaman',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['featured_image' => $e->getMessage()]);
            }
        }

        $page->update($validated);

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil diperbarui');
    }

    public function destroy(Page $page)
    {
        PublicStorageHelper::deletePublic($page->featured_image);

        $page->delete();

        return redirect()
            ->route('admin.pages.index')
            ->with('success', 'Halaman berhasil dihapus');
    }

    public function editBySlug($slug)
    {
        $page = Page::where('slug', $slug)->first();
        if (!$page) {
            $titles = [
                'lpm' => 'Lembaga Penjaminan Mutu (LPM)',
                'lp2m' => 'Lembaga Penelitian dan Pengabdian kepada Masyarakat (LP2M)',
                'ormawa' => 'Organisasi Mahasiswa (ORMAWA)',
                'filosofi-logo' => 'Filosofi Logo',
                'penelitian' => 'Penelitian & Pengabdian',
                'pmb' => 'Penerimaan Mahasiswa Baru (PMB)',
                'prestasi' => 'Prestasi Mahasiswa',
                'gallery-indafa' => 'Gallery INDAFA'
            ];

            $title = $titles[$slug] ?? ucfirst(str_replace('-', ' ', $slug));
            $page = Page::create([
                'title' => $title,
                'slug' => $slug,
                'content' => '<p>Konten halaman ' . $title . ' sedang dalam perbaikan.</p>',
                'status' => 'publish'
            ]);
        }

        return $this->edit($page);
    }
}
