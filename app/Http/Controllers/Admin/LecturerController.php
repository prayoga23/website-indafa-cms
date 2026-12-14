<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LecturerRequest;
use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\StudyProgram;
use App\Support\CampusScopeResolver;
use App\Support\PublicStorageHelper;
use Illuminate\Http\Request;

class LecturerController extends Controller
{
    public function index(Request $request)
    {
        $query = Lecturer::with(['faculty', 'studyProgram'])->latest();

        if ($request->filled('faculty_id')) {
            $query->where('faculty_id', $request->faculty_id);
        }

        if ($request->filled('study_program_id')) {
            $query->where('study_program_id', $request->study_program_id);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nidn', 'like', "%{$search}%")
                  ->orWhere('position', 'like', "%{$search}%");
            });
        }

        $lecturers = $query->paginate(10)->withQueryString();
        $faculties = Faculty::orderBy('name')->get();
        $studyPrograms = StudyProgram::orderBy('name')->get();

        return view('admin.lecturers.index', compact('lecturers', 'faculties', 'studyPrograms'));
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

        return view('admin.lecturers.create', compact(
            'faculties',
            'studyPrograms',
            'defaultFacultyId',
            'defaultStudyProgramId'
        ));
    }

    public function store(LecturerRequest $request)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'photo', 'Foto Dosen', 10)) {
            return back()->withInput()->withErrors(['photo' => $err]);
        }

        $photo = null;

        if ($request->hasFile('photo')) {
            try {
                $photo = PublicStorageHelper::storePublic(
                    $request->file('photo'),
                    'lecturers',
                    'Foto Dosen',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['photo' => $e->getMessage()]);
            }
        }

        Lecturer::create([
            'faculty_id' => $request->faculty_id,
            'study_program_id' => $request->study_program_id,
            'name' => $request->name,
            'nidn' => $request->nidn,
            'position' => $request->position,
            'education' => $request->education,
            'photo' => $photo,
            'bio' => $request->bio,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.lecturers.index')
            ->with('success', 'Dosen berhasil ditambahkan');
    }

    public function show(Lecturer $lecturer)
    {
        return redirect()->route('admin.lecturers.edit', $lecturer);
    }

    public function edit(Lecturer $lecturer)
    {
        $faculties = Faculty::all();
        $studyPrograms = StudyProgram::all();

        return view('admin.lecturers.edit', compact('lecturer', 'faculties', 'studyPrograms'));
    }

    public function update(LecturerRequest $request, Lecturer $lecturer)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'photo', 'Foto Dosen', 10)) {
            return back()->withInput()->withErrors(['photo' => $err]);
        }

        $photo = $lecturer->photo;

        if ($request->hasFile('photo')) {
            try {
                $photo = PublicStorageHelper::replacePublic(
                    $request->file('photo'),
                    'lecturers',
                    $lecturer->photo,
                    'Foto Dosen',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['photo' => $e->getMessage()]);
            }
        }

        $lecturer->update([
            'faculty_id' => $request->faculty_id,
            'study_program_id' => $request->study_program_id,
            'name' => $request->name,
            'nidn' => $request->nidn,
            'position' => $request->position,
            'education' => $request->education,
            'photo' => $photo,
            'bio' => $request->bio,
        ]);

        return redirect()
            ->route('admin.lecturers.index')
            ->with('success', 'Dosen berhasil diupdate');
    }

    public function destroy(Lecturer $lecturer)
    {
        PublicStorageHelper::deletePublic($lecturer->photo);

        $lecturer->delete();

        return back()->with('success', 'Dosen berhasil dihapus');
    }
}
