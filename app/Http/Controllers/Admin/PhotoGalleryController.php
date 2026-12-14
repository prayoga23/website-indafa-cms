<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PhotoGallery;
use App\Support\PublicStorageHelper;
use Illuminate\Http\Request;

class PhotoGalleryController extends Controller
{
    public function index()
    {
        // Ambil data terbaru dengan pagination (6 data per halaman agar cocok dengan grid HTML)
        $photos = PhotoGallery::latest('activity_date')->paginate(6);
        return view('admin.gallery.photo', compact('photos'));
    }

    public function store(Request $request)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'image', 'Foto Dokumentasi', 10)) {
            return back()->withInput()->withErrors(['image' => $err]);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'activity_date' => 'required|date',
        ], PublicStorageHelper::validationMessages([
            'image' => ['label' => 'Foto Dokumentasi', 'max_mb' => 10],
        ]));

        try {
            $path = PublicStorageHelper::storePublic(
                $request->file('image'),
                'gallery',
                'Foto Dokumentasi',
                10
            );
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['image' => $e->getMessage()]);
        }

        PhotoGallery::create([
            'title' => $validated['title'],
            'category' => trim($validated['category']),
            'image_path' => $path,
            'activity_date' => $validated['activity_date'],
        ]);

        return redirect()->back()->with('success', 'Foto dokumentasi berhasil ditambahkan ke galeri!');
    }

    public function destroy(PhotoGallery $photo)
    {
        PublicStorageHelper::deletePublic($photo->image_path);

        $photo->delete();
        return redirect()->back()->with('success', 'Foto dokumentasi berhasil dihapus!');
    }
}
