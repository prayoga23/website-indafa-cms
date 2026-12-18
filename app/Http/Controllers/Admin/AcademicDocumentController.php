<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AcademicDocument;
use App\Support\PublicStorageHelper;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AcademicDocumentController extends Controller
{
    public function index(Request $request)
    {
        AcademicDocument::ensureScopedColumns();

        $user = auth()->user();
        $allowedScopes = AcademicDocument::allowedScopesForUser($user);
        $allowedKeys = array_keys($allowedScopes);
        $sectionOptions = AcademicDocument::sectionOptions();

        $hasTargetScope = AcademicDocument::hasColumnCached('target_scope');
        $hasCategoryTitle = AcademicDocument::hasColumnCached('category_title');
        $hasUserId = AcademicDocument::hasColumnCached('user_id');

        $query = AcademicDocument::query()->latest();

        if ($user && !$user->isSuperAdmin() && $hasTargetScope) {
            $query->where(function ($q) use ($allowedKeys, $user, $hasUserId) {
                $q->whereIn('target_scope', $allowedKeys);
                if ($hasUserId) {
                    $q->orWhere('user_id', $user->id);
                }
            });
        }

        if ($hasTargetScope && $request->filled('scope') && array_key_exists($request->scope, $allowedScopes)) {
            $query->where('target_scope', $request->scope);
        }

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search, $hasCategoryTitle) {
                $q->where('name', 'like', "%{$search}%");
                if ($hasCategoryTitle) {
                    $q->orWhere('category_title', 'like', "%{$search}%");
                }
            });
        }

        $documents = $query->paginate(10)->withQueryString();

        $existingCategories = collect();
        if ($hasCategoryTitle) {
            $catQuery = AcademicDocument::query()
                ->whereNotNull('category_title')
                ->where('category_title', '!=', '');
            if ($user && !$user->isSuperAdmin() && $hasTargetScope) {
                $catQuery->where(function ($q) use ($allowedKeys, $user, $hasUserId) {
                    $q->whereIn('target_scope', $allowedKeys);
                    if ($hasUserId) {
                        $q->orWhere('user_id', $user->id);
                    }
                });
            }
            $existingCategories = $catQuery
                ->distinct()
                ->orderBy('category_title')
                ->pluck('category_title');
        }

        return view('admin.gallery.document', compact(
            'documents',
            'allowedScopes',
            'sectionOptions',
            'existingCategories'
        ));
    }

    public function store(Request $request)
    {
        AcademicDocument::ensureScopedColumns();

        $user = auth()->user();
        $allowedScopes = AcademicDocument::allowedScopesForUser($user);
        $allowedKeys = array_keys($allowedScopes);
        $sectionKeys = array_keys(AcademicDocument::sectionOptions());

        $link = $this->sanitizeLink($request->input('file_path', ''));
        if ($link !== '') {
            $request->merge(['file_path' => $link]);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'category_title' => 'nullable|string|max:255',
            'file_path' => 'required|url|max:2048',
            'year' => 'required|digits:4|integer|min:2000|max:' . (date('Y') + 1),
            'file_extension' => 'nullable|string|max:50',
            'target_scope' => ['required', 'string', Rule::in($allowedKeys)],
            'target_section' => ['nullable', 'string', Rule::in($sectionKeys)],
        ], [
            'name.required' => 'Nama / Judul Dokumen wajib diisi.',
            'file_path.required' => 'Link Tautan Dokumen (Google Drive / Docs) wajib diisi.',
            'file_path.url' => 'Format link dokumen tidak valid. Pastikan diawali dengan https://',
            'year.required' => 'Tahun terbit / berlaku dokumen wajib diisi.',
            'target_scope.required' => 'Silakan pilih halaman/unit tujuan dokumen.',
            'target_scope.in' => 'Anda tidak memiliki izin menambahkan dokumen pada target halaman tersebut.',
        ]);

        $format = $this->detectFormat($request->input('file_extension'), $link);
        $categoryTitle = trim((string) $request->input('category_title', ''));

        $payload = [
            'name' => $request->name,
            'file_path' => $link,
            'file_extension' => strtolower($format),
            'year' => $request->year,
        ];
        if (AcademicDocument::hasColumnCached('category_title')) {
            $payload['category_title'] = $categoryTitle !== '' ? $categoryTitle : null;
        }
        if (AcademicDocument::hasColumnCached('target_scope')) {
            $payload['target_scope'] = $request->target_scope;
        }
        if (AcademicDocument::hasColumnCached('target_section')) {
            $payload['target_section'] = $request->input('target_section') ?: 'dokumen';
        }
        if (AcademicDocument::hasColumnCached('user_id')) {
            $payload['user_id'] = $user?->id;
        }

        AcademicDocument::create($payload);

        return redirect()->back()->with('success', 'Tautan dokumen berhasil disimpan dan langsung ditampilkan di halaman tujuan!');
    }

    public function update(Request $request, AcademicDocument $document)
    {
        AcademicDocument::ensureScopedColumns();

        $user = auth()->user();
        $allowedScopes = AcademicDocument::allowedScopesForUser($user);
        $allowedKeys = array_keys($allowedScopes);
        $sectionKeys = array_keys(AcademicDocument::sectionOptions());

        if (!$this->canManageDocument($user, $document, $allowedKeys)) {
            abort(403, 'Anda tidak memiliki izin untuk mengubah dokumen ini.');
        }

        $link = $this->sanitizeLink($request->input('file_path', ''));
        if ($link !== '') {
            $request->merge(['file_path' => $link]);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'category_title' => 'nullable|string|max:255',
            'file_path' => 'required|url|max:2048',
            'year' => 'required|digits:4|integer|min:2000|max:' . (date('Y') + 1),
            'file_extension' => 'nullable|string|max:50',
            'target_scope' => ['required', 'string', Rule::in($allowedKeys)],
            'target_section' => ['nullable', 'string', Rule::in($sectionKeys)],
        ], [
            'name.required' => 'Nama / Judul Dokumen wajib diisi.',
            'file_path.required' => 'Link Tautan Dokumen (Google Drive / Docs) wajib diisi.',
            'file_path.url' => 'Format link dokumen tidak valid. Pastikan diawali dengan https://',
            'year.required' => 'Tahun terbit / berlaku dokumen wajib diisi.',
            'target_scope.required' => 'Silakan pilih halaman/unit tujuan dokumen.',
            'target_scope.in' => 'Anda tidak memiliki izin memindahkan dokumen ke target halaman tersebut.',
        ]);

        $format = $this->detectFormat($request->input('file_extension'), $link);
        $categoryTitle = trim((string) $request->input('category_title', ''));

        $payload = [
            'name' => $request->name,
            'file_path' => $link,
            'file_extension' => strtolower($format),
            'year' => $request->year,
        ];
        if (AcademicDocument::hasColumnCached('category_title')) {
            $payload['category_title'] = $categoryTitle !== '' ? $categoryTitle : null;
        }
        if (AcademicDocument::hasColumnCached('target_scope')) {
            $payload['target_scope'] = $request->target_scope;
        }
        if (AcademicDocument::hasColumnCached('target_section')) {
            $payload['target_section'] = $request->input('target_section') ?: 'dokumen';
        }

        $document->update($payload);

        return redirect()->back()->with('success', 'Data dokumen berhasil diperbarui!');
    }

    public function destroy(AcademicDocument $document)
    {
        AcademicDocument::ensureScopedColumns();

        $user = auth()->user();
        $allowedKeys = array_keys(AcademicDocument::allowedScopesForUser($user));

        if (!$this->canManageDocument($user, $document, $allowedKeys)) {
            abort(403, 'Anda tidak memiliki izin untuk menghapus dokumen ini.');
        }

        try {
            if (! $document->isExternal()) {
                PublicStorageHelper::deletePublic($document->file_path);
            }

            $document->delete();
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal menghapus dokumen: ' . $e->getMessage());
        }

        return redirect()->back()->with('success', 'Dokumen berhasil dihapus dari sistem.');
    }

    private function sanitizeLink(string $link): string
    {
        $link = trim($link);
        if ($link !== '' && !Str::startsWith($link, ['http://', 'https://'])) {
            $link = 'https://' . $link;
        }
        return $link;
    }

    private function detectFormat(?string $format, string $link): string
    {
        if (!empty($format)) {
            return $format;
        }

        $lowerLink = strtolower($link);
        if (str_contains($lowerLink, 'docs.google.com/document')) {
            return 'docs';
        }
        if (str_contains($lowerLink, 'docs.google.com/spreadsheets')) {
            return 'xlsx';
        }
        if (str_contains($lowerLink, 'docs.google.com/presentation')) {
            return 'pptx';
        }
        if (str_contains($lowerLink, 'drive.google.com')) {
            return 'gdrive';
        }
        if (str_ends_with($lowerLink, '.pdf')) {
            return 'pdf';
        }
        if (str_ends_with($lowerLink, '.docx') || str_ends_with($lowerLink, '.doc')) {
            return 'docx';
        }
        if (str_ends_with($lowerLink, '.xlsx') || str_ends_with($lowerLink, '.xls')) {
            return 'xlsx';
        }

        return 'gdrive';
    }

    private function canManageDocument($user, AcademicDocument $document, array $allowedKeys): bool
    {
        if (!$user || $user->isSuperAdmin()) {
            return true;
        }

        return in_array($document->target_scope, $allowedKeys, true)
            || ($document->user_id && (int) $document->user_id === (int) $user->id);
    }
}
