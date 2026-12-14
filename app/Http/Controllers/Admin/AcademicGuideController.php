<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicGuidebook;
use App\Models\AcademicProcedureStep;
use App\Support\PublicStorageHelper;
use Illuminate\Http\Request;

class AcademicGuideController extends Controller
{
    public function index()
    {
        $books = AcademicGuidebook::all();
        $steps = AcademicProcedureStep::orderBy('step_number', 'asc')->get();

        $krsSteps = $steps->where('flow_type', 'krs');
        $skripsiSteps = $steps->where('flow_type', 'skripsi');

        return view('admin.guide.index', compact('books', 'krsSteps', 'skripsiSteps'));
    }

    // Aksi Simpan Buku Pedoman Utama
    public function storeBook(Request $request)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'pdf_file', 'File Buku Pedoman PDF', 10)) {
            return back()->withInput()->withErrors(['pdf_file' => $err]);
        }

        $validated = $request->validate([
            'title'              => 'required|string|max:255',
            'badge_text'         => 'required|string|max:50',
            'badge_class'        => 'required|string',
            'icon_class'         => 'required|string',
            'icon_wrapper_class' => 'required|string',
            'description'        => 'required|string',
            'pdf_file'           => 'required|file|mimes:pdf|max:10240',
        ], PublicStorageHelper::validationMessages([
            'pdf_file' => ['label' => 'File Buku Pedoman PDF', 'max_mb' => 10],
        ]));

        try {
            $filePath = PublicStorageHelper::storePublic(
                $request->file('pdf_file'),
                'guidebooks',
                'File Buku Pedoman PDF',
                10
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['pdf_file' => $e->getMessage()]);
        }

        AcademicGuidebook::create([
            'title' => $validated['title'],
            'badge_text' => $validated['badge_text'],
            'badge_class' => $validated['badge_class'],
            'icon_class' => $validated['icon_class'],
            'icon_wrapper_class' => $validated['icon_wrapper_class'],
            'description' => $validated['description'],
            'file_path' => $filePath,
        ]);

        return redirect()->back()->with('success_book', 'Buku pedoman baru berhasil diterbitkan!');
    }

    // Aksi Tambah Langkah Alur Prosedur
    public function storeStep(Request $request)
    {
        $validated = $request->validate([
            'flow_type'   => 'required|in:krs,skripsi',
            'step_number' => 'required|integer|min:1',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        AcademicProcedureStep::create($validated);
        return redirect()->back()->with('success_step', 'Tahapan prosedur baru berhasil ditambahkan!');
    }

    // Aksi Hapus Buku
    public function destroyBook(AcademicGuidebook $guidebook)
    {
        PublicStorageHelper::deletePublic($guidebook->file_path);
        $guidebook->delete();
        return redirect()->back()->with('success_book', 'Buku pedoman telah berhasil dihapus.');
    }

    // Aksi Hapus Langkah Prosedur
    public function destroyStep(AcademicProcedureStep $procedureStep)
    {
        $procedureStep->delete();
        return redirect()->back()->with('success_step', 'Tahapan alur prosedur telah berhasil dihapus.');
    }
}
