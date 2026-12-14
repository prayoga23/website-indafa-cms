<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use App\Models\Faculty;
use Illuminate\Support\Str;
use App\Http\Requests\StudyProgramRequest;
use App\Support\PublicStorageHelper;

class StudyProgramController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    $studyPrograms = StudyProgram::with('faculty')
        ->latest()
        ->paginate(10);

    return view(
        'admin.study-programs.index',
        compact('studyPrograms')
    );
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    $faculties = Faculty::orderBy('name')
        ->get();

    return view(
        'admin.study-programs.create',
        compact('faculties')
    );
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(
    StudyProgramRequest $request
)
{
    if ($err = PublicStorageHelper::validateUploadedFile($request, 'logo', 'Logo Program Studi', 10)) {
        return back()->withInput()->withErrors(['logo' => $err]);
    }

    $logo = null;

    if ($request->hasFile('logo')) {
        try {
            $logo = PublicStorageHelper::storePublic(
                $request->file('logo'),
                'study-programs',
                'Logo Program Studi',
                10
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['logo' => $e->getMessage()]);
        }
    }

    StudyProgram::create([
        'faculty_id' => $request->faculty_id,

        'name' => $request->name,

        'slug' => $this->generateUniqueSlug($request->name),

        'degree' => $request->degree,

        'accreditation' => $request->accreditation,

        'head_of_program' => $request->head_of_program,

        'logo' => $logo,

        'vision' => $request->vision,

        'mission' => $request->mission,

        'description' => $request->description,
    ]);

    return redirect()
        ->route('admin.study-programs.index')
        ->with(
            'success',
            'Program studi berhasil ditambahkan'
        );
}

    /**
     * Display the specified resource.
     */
    public function show(StudyProgram $studyProgram)
    {
        return redirect()->route('admin.study-programs.edit', $studyProgram);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(StudyProgram $studyProgram)
    {
        $faculties = Faculty::orderBy('name')->get();

    return view(
        'admin.study-programs.edit',
        compact(
            'studyProgram',
            'faculties'
        )
    );
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(
    StudyProgramRequest $request,
    StudyProgram $studyProgram
)
{
    if ($err = PublicStorageHelper::validateUploadedFile($request, 'logo', 'Logo Program Studi', 10)) {
        return back()->withInput()->withErrors(['logo' => $err]);
    }

    $logo = $studyProgram->logo;

    if ($request->hasFile('logo')) {
        try {
            $logo = PublicStorageHelper::replacePublic(
                $request->file('logo'),
                'study-programs',
                $studyProgram->logo,
                'Logo Program Studi',
                10
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['logo' => $e->getMessage()]);
        }
    }

    $slug = $studyProgram->name !== $request->name
        ? $this->generateUniqueSlug($request->name, $studyProgram->id)
        : $studyProgram->slug;

    $studyProgram->update([

        'faculty_id' => $request->faculty_id,

        'name' => $request->name,

        'slug' => $slug,

        'degree' => $request->degree,

        'accreditation' => $request->accreditation,

        'head_of_program' => $request->head_of_program,

        'logo' => $logo,

        'vision' => $request->vision,

        'mission' => $request->mission,

        'description' => $request->description,
    ]);

    return redirect()
        ->route('admin.study-programs.index')
        ->with(
            'success',
            'Program Studi berhasil diperbarui'
        );
}

    /**
     * Remove the specified resource from storage.
     */
   public function destroy(
    StudyProgram $studyProgram
)
{
    PublicStorageHelper::deletePublic($studyProgram->logo);

    $studyProgram->delete();

    return redirect()
        ->route('admin.study-programs.index')
        ->with(
            'success',
            'Program Studi berhasil dihapus'
        );
}

private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
{
    $slug = Str::slug($name);
    $original = $slug;
    $counter = 1;

    while (
        StudyProgram::where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()
    ) {
        $slug = $original . '-' . $counter;
        $counter++;
    }

    return $slug;
}
}
