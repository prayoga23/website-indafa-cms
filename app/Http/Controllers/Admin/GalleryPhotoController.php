<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\GalleryPhoto;
use App\Support\PublicStorageHelper;
use Illuminate\Http\Request;

class GalleryPhotoController extends Controller
{
    public function store(
        Request $request,
        Gallery $gallery
    ) {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'images', 'Foto Album', 10)) {
            return back()->withInput()->withErrors(['images' => $err]);
        }

        $request->validate([
            'images' => 'required|array|min:1',
            'images.*' => 'image|mimes:jpg,jpeg,png,webp,gif|max:10240',
        ], array_merge(
            PublicStorageHelper::validationMessages([
                'images' => ['label' => 'Foto Album', 'max_mb' => 10],
                'images.*' => ['label' => 'Foto Album', 'max_mb' => 10],
            ])
        ));

        foreach ($request->file('images') as $image) {
            try {
                $path = PublicStorageHelper::storePublic(
                    $image,
                    'gallery-photos',
                    'Foto Album',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['images' => $e->getMessage()]);
            }

            GalleryPhoto::create([
                'gallery_id' => $gallery->id,
                'image' => $path,
            ]);
        }

        return back()->with(
            'success',
            'Foto berhasil diupload'
        );
    }

    public function destroy(
        GalleryPhoto $galleryPhoto
    ) {
        PublicStorageHelper::deletePublic($galleryPhoto->image);

        $galleryPhoto->delete();

        return back()->with(
            'success',
            'Foto berhasil dihapus'
        );
    }
}
