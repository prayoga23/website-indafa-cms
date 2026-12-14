<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicCalendar;
use App\Models\AcademicSetting;
use App\Support\PublicStorageHelper;
use Illuminate\Http\Request;

class AcademicCalendarController extends Controller
{
    // Menampilkan halaman dashboard manajemen kalender akademik
    public function index()
    {
        $agendas = AcademicCalendar::orderBy('order_position', 'asc')->get();

        $ganjilAgendas = $agendas->where('semester_type', 'ganjil');
        $genapAgendas  = $agendas->where('semester_type', 'genap');
        $setting       = AcademicSetting::first();

        return view('admin.calendar.index', compact('ganjilAgendas', 'genapAgendas', 'setting'));
    }

    // Menyimpan butir agenda kegiatan baru
    public function storeAgenda(Request $request)
    {
        $validated = $request->validate([
            'semester_type'  => 'required|in:ganjil,genap',
            'activity_name'  => 'required|string|max:255',
            'date_range'     => 'required|string|max:255',
            'color_class'    => 'nullable|string|max:50',
            'order_position' => 'required|integer|min:0',
        ]);

        AcademicCalendar::create($validated);

        return redirect()->back()->with('success_agenda', 'Agenda akademik baru berhasil ditambahkan!');
    }

    // Mengunggah atau memperbarui file SK Dokumen PDF Resmi
    public function updatePdf(Request $request)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'pdf_file', 'File SK PDF', 10)) {
            return back()->withInput()->withErrors(['pdf_file' => $err]);
        }

        $request->validate([
            'pdf_file' => 'required|file|mimes:pdf|max:10240',
        ], PublicStorageHelper::validationMessages([
            'pdf_file' => ['label' => 'File SK PDF', 'max_mb' => 10],
        ]));

        $setting = AcademicSetting::first() ?? new AcademicSetting();

        if ($request->hasFile('pdf_file')) {
            try {
                $path = PublicStorageHelper::replacePublic(
                    $request->file('pdf_file'),
                    'academic',
                    $setting->pdf_file_path,
                    'File SK PDF',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['pdf_file' => $e->getMessage()]);
            }
            $setting->pdf_file_path = $path;
            $setting->save();
        }

        return redirect()->back()->with('success_pdf', 'Dokumen PDF Kalender Akademik berhasil diperbarui!');
    }

    // Menghapus agenda kegiatan akademis
    public function destroyAgenda(AcademicCalendar $calendar)
    {
        $calendar->delete();
        return redirect()->back()->with('success_agenda', 'Agenda akademik berhasil dihapus!');
    }
}
