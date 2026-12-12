<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\Faculty;
use App\Models\News;
use App\Models\StudyProgram;
use App\Support\CampusScopeResolver;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with(['faculty', 'studyProgram', 'user'])
            ->latestPublished()
            ->paginate(10);

        return view('admin.news.index', compact('news'));
    }

    public function create()
    {
        $faculties = Faculty::all();
        $studyPrograms = StudyProgram::all();

        $user = auth()->user();
        $defaultFacultyId = null;
        $defaultStudyProgramId = null;

        if ($user && !$user->isSuperAdmin()) {
            $defaultFacultyId = $user->faculty_id
                ?? ($user->faculty_code ? CampusScopeResolver::resolveFaculty($user->faculty_code)?->id : null);
            $defaultStudyProgramId = $user->study_program_id
                ?? ($user->prodi_code ? CampusScopeResolver::resolvePrimaryStudyProgram($user->prodi_code)?->id : null);
        }

        return view('admin.news.create', compact(
            'faculties',
            'studyPrograms',
            'defaultFacultyId',
            'defaultStudyProgramId'
        ));
    }

    public function store(NewsRequest $request)
    {
        if ($request->file('thumbnail') && !$request->file('thumbnail')->isValid()) {
            $errorCode = $request->file('thumbnail')->getError();
            $errorMsg = match ($errorCode) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran file gambar melebihi batas upload server. Silakan gunakan file gambar dengan ukuran di bawah 5 MB.',
                UPLOAD_ERR_PARTIAL => 'File gambar hanya terunggah sebagian. Silakan coba lagi.',
                default => 'Terjadi kendala saat mengunggah gambar (Kode: ' . $errorCode . ').',
            };
            return back()->withInput()->withErrors(['thumbnail' => $errorMsg]);
        }

        $thumbnail = null;

        if ($request->hasFile('thumbnail')) {
            $stored = $request->file('thumbnail')->store('news', 'public');
            if ($stored === false) {
                return back()->withInput()->withErrors([
                    'thumbnail' => 'Gagal menyimpan file gambar ke storage server. Pastikan folder storage/app/public dapat ditulis.',
                ]);
            }
            $thumbnail = $stored;
            $this->mirrorPublicStorageFile($thumbnail);
        }

        $slug = $this->generateUniqueSlug($request->title);
        $publishedAt = $request->filled('published_at')
            ? Carbon::parse($request->published_at)->setTimeFrom(now())
            : now();

        $payload = [
            'faculty_id' => $request->faculty_id,
            'study_program_id' => $request->study_program_id,
            'user_id' => auth()->id(),
            'title' => $request->title,
            'slug' => $slug,
            'thumbnail' => $thumbnail,
            'content' => $request->content,
            'status' => $request->status,
        ];

        if (News::hasColumnCached('published_at')) {
            $payload['published_at'] = $publishedAt;
            News::create($payload);
        } else {
            $news = new News($payload);
            if ($request->filled('published_at')) {
                $news->created_at = $publishedAt;
                $news->updated_at = now();
            }
            $news->save();
        }

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil dibuat');
    }

    public function edit(News $news)
    {
        $faculties = Faculty::all();
        $studyPrograms = StudyProgram::all();

        return view('admin.news.edit', compact('news', 'faculties', 'studyPrograms'));
    }

    public function update(NewsRequest $request, News $news)
    {
        if ($request->file('thumbnail') && !$request->file('thumbnail')->isValid()) {
            $errorCode = $request->file('thumbnail')->getError();
            $errorMsg = match ($errorCode) {
                UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => 'Ukuran file gambar melebihi batas upload server. Silakan gunakan file gambar dengan ukuran di bawah 5 MB.',
                UPLOAD_ERR_PARTIAL => 'File gambar hanya terunggah sebagian. Silakan coba lagi.',
                default => 'Terjadi kendala saat mengunggah gambar (Kode: ' . $errorCode . ').',
            };
            return back()->withInput()->withErrors(['thumbnail' => $errorMsg]);
        }

        $thumbnail = $news->thumbnail;

        if ($request->hasFile('thumbnail')) {
            if ($news->thumbnail && $news->thumbnail !== '0') {
                Storage::disk('public')->delete($news->thumbnail);
                if (file_exists(public_path('storage/' . $news->thumbnail)) && !is_link(public_path('storage'))) {
                    @unlink(public_path('storage/' . $news->thumbnail));
                }
            }

            $stored = $request->file('thumbnail')->store('news', 'public');
            if ($stored === false) {
                return back()->withInput()->withErrors([
                    'thumbnail' => 'Gagal menyimpan file gambar ke storage server. Pastikan folder storage/app/public dapat ditulis.',
                ]);
            }
            $thumbnail = $stored;
            $this->mirrorPublicStorageFile($thumbnail);
        } elseif ($thumbnail === '0' || $thumbnail === 0) {
            $thumbnail = null;
        }

        $slug = $this->generateUniqueSlug($request->title, $news->id);

        $existingTime = $news->published_at ?? $news->created_at ?? now();
        $publishedAt = $request->filled('published_at')
            ? Carbon::parse($request->published_at)->setTimeFrom($existingTime)
            : $existingTime;

        $payload = [
            'faculty_id' => $request->faculty_id,
            'study_program_id' => $request->study_program_id,
            'title' => $request->title,
            'slug' => $slug,
            'thumbnail' => $thumbnail,
            'content' => $request->content,
            'status' => $request->status,
        ];

        if (News::hasColumnCached('published_at')) {
            $payload['published_at'] = $publishedAt;
            $news->update($payload);
        } else {
            $news->fill($payload);
            if ($request->filled('published_at')) {
                $news->created_at = $publishedAt;
            }
            $news->save();
        }

        return redirect()
            ->route('admin.news.index')
            ->with('success', 'Berita berhasil diupdate');
    }

    public function destroy(News $news)
    {
        if ($news->thumbnail) {
            Storage::disk('public')->delete($news->thumbnail);
        }

        $news->delete();

        return back()->with('success', 'Berita berhasil dihapus');
    }

    public function show($id)
    {
        $news = News::findOrFail($id);

        return view('admin.news.show', compact('news'));
    }

    private function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $slug = Str::slug($title);
        $originalSlug = $slug;
        $counter = 1;

        while (
            News::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $originalSlug . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    private function mirrorPublicStorageFile(string $relativePath): void
    {
        $dest = public_path('storage/' . $relativePath);
        if (!file_exists($dest)) {
            $dir = dirname($dest);
            if (!is_dir($dir)) {
                @mkdir($dir, 0755, true);
            }
            @copy(storage_path('app/public/' . $relativePath), $dest);
        }
    }
}
