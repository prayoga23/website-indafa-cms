<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\AcademicDocument;
use Illuminate\Http\Request;

class DownloadController extends Controller
{
    /**
     * Menampilkan daftar dokumen akademik dengan pengelompokan kategori & fitur pencarian
     */
    public function index(Request $request)
    {
        $hasTargetScope = AcademicDocument::hasColumnCached('target_scope');
        $hasCategoryTitle = AcademicDocument::hasColumnCached('category_title');

        $query = AcademicDocument::query();

        if ($hasTargetScope) {
            $query->where(function ($q) {
                $q->where('target_scope', 'global')
                  ->orWhereNull('target_scope');
            });
        }

        if ($hasCategoryTitle) {
            $query->orderByRaw('CASE WHEN category_title IS NULL OR category_title = "" THEN 1 ELSE 0 END ASC')
                ->orderBy('category_title', 'asc');
        }

        $query->orderBy('year', 'desc')
            ->orderBy('name', 'asc');

        $search = $request->get('search');
        if (!empty($search)) {
            $query->where(function ($q) use ($search, $hasCategoryTitle) {
                $q->where('name', 'like', '%' . $search . '%');
                if ($hasCategoryTitle) {
                    $q->orWhere('category_title', 'like', '%' . $search . '%');
                }
            });
        }

        $documents = $query->paginate(20)->withQueryString();
        $groupedDocuments = AcademicDocument::groupByCategory($documents->getCollection(), 'Dokumen Akademik');

        return view('frontend.dokumen.index', compact('documents', 'groupedDocuments', 'search'));
    }
}
