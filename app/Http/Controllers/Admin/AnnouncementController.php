<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAnnouncementRequest;
use App\Http\Requests\UpdateAnnouncementRequest;
use App\Models\Announcement;
use App\Models\Faculty;
use App\Models\StudyProgram;
use App\Support\CampusScopeResolver;
use Illuminate\Support\Str;

class AnnouncementController extends Controller
{
    public function index()
    {
        Announcement::ensureScopedColumns();
        $relations = array_values(array_filter([
            Announcement::hasColumnCached('faculty_id') ? 'faculty' : null,
            Announcement::hasColumnCached('study_program_id') ? 'studyProgram' : null,
        ]));
        $announcements = Announcement::with($relations)
            ->latestPublished()
            ->paginate(10);

        return view(
            'admin.announcements.index',
            compact('announcements')
        );
    }

    public function create()
    {
        $faculties = Faculty::all();
        $studyPrograms = StudyProgram::all();
        $user = auth()->user();

        $defaultFacultyId = null;
        $defaultStudyProgramId = null;
        $defaultUnitCode = null;

        if ($user && !$user->isSuperAdmin()) {
            $defaultFacultyId = $user->faculty_id
                ?? ($user->faculty_code ? CampusScopeResolver::resolveFaculty($user->faculty_code)?->id : null);
            $defaultStudyProgramId = $user->study_program_id
                ?? ($user->prodi_code ? CampusScopeResolver::resolvePrimaryStudyProgram($user->prodi_code)?->id : null);
            $defaultUnitCode = $user->unit_code ?: null;
        }

        return view('admin.announcements.create', compact(
            'faculties',
            'studyPrograms',
            'defaultFacultyId',
            'defaultStudyProgramId',
            'defaultUnitCode'
        ));
    }

    public function store(StoreAnnouncementRequest $request)
    {
        Announcement::ensureScopedColumns();

        $validated = $request->validated();
        $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        $validated['user_id'] = auth()->id();

        Announcement::create(Announcement::filterExistingColumns($validated));

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function show(Announcement $announcement)
    {
        return view(
            'admin.announcements.show',
            compact('announcement')
        );
    }

    public function edit(Announcement $announcement)
    {
        $faculties = Faculty::all();
        $studyPrograms = StudyProgram::all();

        return view(
            'admin.announcements.edit',
            compact('announcement', 'faculties', 'studyPrograms')
        );
    }

    public function update(
        UpdateAnnouncementRequest $request,
        Announcement $announcement
    ) {
        $validated = $request->validated();

        if ($announcement->title != $validated['title']) {
            $validated['slug'] = Str::slug($validated['title']) . '-' . time();
        }

        Announcement::ensureScopedColumns();
        $announcement->update(Announcement::filterExistingColumns($validated));

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
