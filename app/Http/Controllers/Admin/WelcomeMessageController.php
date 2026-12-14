<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WelcomeMessage;
use App\Support\PublicStorageHelper;
use Illuminate\Http\Request;

class WelcomeMessageController extends Controller
{
    // Halaman Utama/Index Sambutan di Backend Admin
    public function index()
    {
        // Mengambil data pertama. Jika belum ada, akan mengembalikan null
        $welcome = WelcomeMessage::first();

        return view('admin.beranda.sambutan', compact('welcome'));
    }

    // Proses Create atau Update (Menggunakan updateOrCreate)
    public function update(Request $request)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'kaprodi_image', 'Foto Pimpinan', 10)) {
            return back()->withInput()->withErrors(['kaprodi_image' => $err]);
        }

        $validated = $request->validate([
            'kaprodi_name'   => 'required|string|max:255',
            'kaprodi_title'  => 'required|string|max:255',
            'kaprodi_image'  => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'quote'          => 'required|string',
            'welcome_text_1' => 'required|string',
            'welcome_text_2' => 'nullable|string',
            'profile_link'   => 'nullable|string',
            'contact_link'   => 'nullable|string',
        ], PublicStorageHelper::validationMessages([
            'kaprodi_image' => ['label' => 'Foto Pimpinan', 'max_mb' => 10],
        ]));

        $welcome = WelcomeMessage::first();
        $data = [
            'kaprodi_name' => $validated['kaprodi_name'],
            'kaprodi_title' => $validated['kaprodi_title'],
            'quote' => $validated['quote'],
            'welcome_text_1' => $validated['welcome_text_1'],
            'welcome_text_2' => $validated['welcome_text_2'] ?? null,
            'profile_link' => $validated['profile_link'] ?? null,
            'contact_link' => $validated['contact_link'] ?? null,
        ];

        // Manajemen Upload Foto Kaprodi
        if ($request->hasFile('kaprodi_image')) {
            try {
                $data['kaprodi_image'] = PublicStorageHelper::replacePublic(
                    $request->file('kaprodi_image'),
                    'welcome',
                    $welcome?->kaprodi_image,
                    'Foto Pimpinan',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['kaprodi_image' => $e->getMessage()]);
            }
        }

        if ($welcome) {
            $welcome->update($data);
        } else {
            WelcomeMessage::create($data);
        }

        return redirect()->route('admin.sambutan.index')->with('success', 'Sambutan Ketua Prodi berhasil diperbarui!');
    }
}
