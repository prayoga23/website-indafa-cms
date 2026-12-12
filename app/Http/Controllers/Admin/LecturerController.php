<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\LecturerRequest;
use App\Models\Faculty;
use App\Models\Lecturer;
use App\Models\StudyProgram;
use App\Support\CampusScopeResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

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
        $photo = null;

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo')->store('lecturers', 'public');
            $this->mirrorPublicStorageFile($photo);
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

    public function edit(Lecturer $lecturer)
    {
        $faculties = Faculty::all();
        $studyPrograms = StudyProgram::all();

        return view('admin.lecturers.edit', compact('lecturer', 'faculties', 'studyPrograms'));
    }

    public function update(LecturerRequest $request, Lecturer $lecturer)
    {
        $photo = $lecturer->photo;

        if ($request->hasFile('photo')) {
            if ($lecturer->photo) {
                Storage::disk('public')->delete($lecturer->photo);
                if (file_exists(public_path('storage/' . $lecturer->photo)) && !is_link(public_path('storage'))) {
                    @unlink(public_path('storage/' . $lecturer->photo));
                }
            }

            $photo = $request->file('photo')->store('lecturers', 'public');
            $this->mirrorPublicStorageFile($photo);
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
        if ($lecturer->photo) {
            Storage::disk('public')->delete($lecturer->photo);
        }

        $lecturer->delete();

        return back()->with('success', 'Dosen berhasil dihapus');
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
