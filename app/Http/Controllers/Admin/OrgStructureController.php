<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OrganizationalStructure;
use App\Support\PublicStorageHelper;
use Illuminate\Http\Request;

class OrgStructureController extends Controller
{
    // Menampilkan halaman dashboard struktur organisasi
    public function index()
    {
        $managements = OrganizationalStructure::where('category', 'management')
            ->orderBy('order_position', 'asc')
            ->get();

        $staffs = OrganizationalStructure::where('category', 'staff')
            ->orderBy('order_position', 'asc')
            ->get();

        return view('admin.structure.index', compact('managements', 'staffs'));
    }

    // Menyimpan data pengurus/staf baru
    public function store(Request $request)
    {
        if ($err = PublicStorageHelper::validateUploadedFile($request, 'photo', 'Foto Personel', 10)) {
            return back()->withInput()->withErrors(['photo' => $err]);
        }

        $validated = $request->validate([
            'category'       => 'required|in:management,staff',
            'role'           => 'required|string|max:255',
            'name'           => 'required|string|max:255',
            'nip'            => 'nullable|string|max:50',
            'photo'          => 'nullable|image|mimes:jpeg,png,jpg,webp,gif|max:10240',
            'order_position' => 'required|integer|min:0',
        ], PublicStorageHelper::validationMessages([
            'photo' => ['label' => 'Foto Personel', 'max_mb' => 10],
        ]));

        $data = [
            'category' => $validated['category'],
            'role' => $validated['role'],
            'name' => $validated['name'],
            'nip' => $validated['nip'] ?? null,
            'order_position' => $validated['order_position'],
        ];

        if ($request->hasFile('photo')) {
            try {
                $data['photo'] = PublicStorageHelper::storePublic(
                    $request->file('photo'),
                    'organization',
                    'Foto Personel',
                    10
                );
            } catch (\RuntimeException $e) {
                return back()->withInput()->withErrors(['photo' => $e->getMessage()]);
            }
        }

        OrganizationalStructure::create($data);

        return redirect()->back()->with('success', 'Data personel struktur organisasi berhasil ditambahkan!');
    }

    // Menghapus data pengurus/staf
    public function destroy(OrganizationalStructure $organizationalStructure)
    {
        PublicStorageHelper::deletePublic($organizationalStructure->photo);

        $organizationalStructure->delete();

        return redirect()->back()->with('success', 'Personel berhasil dihapus dari struktur organisasi!');
    }
}
