<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HistoryInfo;
use App\Models\HistoryTimeline;
use App\Support\PublicStorageHelper;
use Illuminate\Http\Request;

class HistoryController extends Controller
{
    // Menampilkan halaman dashboard manajemen sejarah (Info & List Timeline)
    public function index()
    {
        $info = HistoryInfo::first();
        $timelines = HistoryTimeline::orderBy('year', 'asc')->get();

        return view('admin.history.index', compact('info', 'timelines'));
    }

    // Memperbarui informasi Latar Belakang (Single Row)
    public function updateInfo(Request $request)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'image', 'Gambar Sejarah', 10)) {
            return back()->withInput()->withErrors(['image' => $err]);
        }

        $validated = $request->validate([
            'title'  => 'required|string|max:255',
            'text_1' => 'required|string',
            'text_2' => 'nullable|string',
            'image'  => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
        ], PublicStorageHelper::validationMessages([
            'image' => ['label' => 'Gambar Sejarah', 'max_mb' => 10],
        ]));

        $info = HistoryInfo::first();
        $data = [
            'title' => $validated['title'],
            'text_1' => $validated['text_1'],
            'text_2' => $validated['text_2'] ?? null,
        ];

        if ($request->hasFile('image')) {
            try {
                $data['image'] = PublicStorageHelper::replacePublic(
                    $request->file('image'),
                    'history',
                    $info?->image,
                    'Gambar Sejarah',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['image' => $e->getMessage()]);
            }
        }

        if ($info) {
            $info->update($data);
        } else {
            HistoryInfo::create($data);
        }

        return redirect()->back()->with('success', 'Latar belakang sejarah berhasil diperbarui!');
    }

    // Menyimpan Milestone/Timeline Baru
    public function storeTimeline(Request $request)
    {
        $validated = $request->validate([
            'year'        => 'required|numeric|digits:4',
            'title'       => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        HistoryTimeline::create($validated);

        return redirect()->back()->with('success_timeline', 'Milestone tahun baru berhasil ditambahkan!');
    }

    // Menghapus data Milestone/Timeline
    public function destroyTimeline(HistoryTimeline $historyTimeline)
    {
        $historyTimeline->delete();
        return redirect()->back()->with('success_timeline', 'Milestone berhasil dihapus!');
    }
}
