<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\NewsRequest;
use App\Models\Faculty;
use App\Models\News;
use App\Models\StudyProgram;
use App\Support\CampusScopeResolver;
use App\Support\PublicStorageHelper;
use Carbon\Carbon;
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

        $requestedProdi = request()->query('prodi');
        if ($requestedProdi && $user && $user->canAccessProdi($requestedProdi)) {
            $scopedProdi = CampusScopeResolver::resolvePrimaryStudyProgram($requestedProdi);
            if ($scopedProdi) {
                $defaultStudyProgramId = $scopedProdi->id;
                $defaultFacultyId = $scopedProdi->faculty_id ?? $defaultFacultyId;
            }
        } elseif ($user && !$user->isSuperAdmin()) {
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
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'thumbnail', 'Thumbnail berita', 10)) {
            return back()->withInput()->withErrors(['thumbnail' => $err]);
        }

        $thumbnail = null;

        if ($request->hasFile('thumbnail')) {
            try {
                $thumbnail = PublicStorageHelper::storePublic(
                    $request->file('thumbnail'),
                    'news',
                    'Thumbnail berita',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['thumbnail' => $e->getMessage()]);
            }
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
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'thumbnail', 'Thumbnail berita', 10)) {
            return back()->withInput()->withErrors(['thumbnail' => $err]);
        }

        $thumbnail = $news->thumbnail;

        if ($request->hasFile('thumbnail')) {
            try {
                $oldThumb = ($news->thumbnail && $news->thumbnail !== '0') ? $news->thumbnail : null;
                $thumbnail = PublicStorageHelper::replacePublic(
                    $request->file('thumbnail'),
                    'news',
                    $oldThumb,
                    'Thumbnail berita',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['thumbnail' => $e->getMessage()]);
            }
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
        PublicStorageHelper::deletePublic($news->thumbnail);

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
}
