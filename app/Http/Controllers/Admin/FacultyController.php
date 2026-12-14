<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\FacultyRequest;
use App\Models\Faculty;
use App\Support\PublicStorageHelper;
use Illuminate\Support\Str;

class FacultyController extends Controller
{
    public function index()
    {
        $faculties = Faculty::latest()->paginate(10);

        return view('admin.faculties.index', compact('faculties'));
    }

    public function create()
    {
        return view('admin.faculties.create');
    }

    public function store(FacultyRequest $request)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'logo', 'Logo Fakultas', 10)) {
            return back()->withInput()->withErrors(['logo' => $err]);
        }

        $logo = null;

        if ($request->hasFile('logo')) {
            try {
                $logo = PublicStorageHelper::storePublic(
                    $request->file('logo'),
                    'faculties',
                    'Logo Fakultas',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['logo' => $e->getMessage()]);
            }
        }

        Faculty::create([
            'name' => $request->name,
            'slug' => $this->generateUniqueSlug($request->name),
            'dean' => $request->dean,
            'description' => $request->description,
            'logo' => $logo,
            'is_active' => true,
        ]);

        return redirect()
            ->route('admin.faculties.index')
            ->with('success', 'Fakultas berhasil ditambahkan');
    }

    public function show(Faculty $faculty)
    {
        return redirect()->route('admin.faculties.edit', $faculty);
    }

    public function edit(Faculty $faculty)
    {
        return view('admin.faculties.edit', compact('faculty'));
    }

    public function update(FacultyRequest $request, Faculty $faculty)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'logo', 'Logo Fakultas', 10)) {
            return back()->withInput()->withErrors(['logo' => $err]);
        }

        $logo = $faculty->logo;

        if ($request->hasFile('logo')) {
            try {
                $logo = PublicStorageHelper::replacePublic(
                    $request->file('logo'),
                    'faculties',
                    $faculty->logo,
                    'Logo Fakultas',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['logo' => $e->getMessage()]);
            }
        }

        $slug = $faculty->name !== $request->name
            ? $this->generateUniqueSlug($request->name, $faculty->id)
            : $faculty->slug;

        $faculty->update([
            'name' => $request->name,
            'slug' => $slug,
            'dean' => $request->dean,
            'description' => $request->description,
            'logo' => $logo,
        ]);

        return redirect()
            ->route('admin.faculties.index')
            ->with('success', 'Fakultas berhasil diupdate');
    }

    public function destroy(Faculty $faculty)
    {
        PublicStorageHelper::deletePublic($faculty->logo);

        $faculty->delete();

        return back()
            ->with('success', 'Fakultas berhasil dihapus');
    }

    private function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $counter = 1;

        while (
            Faculty::where('slug', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $original . '-' . $counter;
            $counter++;
        }

        return $slug;
    }
}
