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
        $query = AcademicDocument::query()
            ->where(function ($q) {
                $q->where('target_scope', 'global')
                  ->orWhereNull('target_scope');
            })
            ->orderByRaw('CASE WHEN category_title IS NULL OR category_title = "" THEN 1 ELSE 0 END ASC')
            ->orderBy('category_title', 'asc')
            ->orderBy('year', 'desc')
            ->orderBy('name', 'asc');

        $search = $request->get('search');
        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%')
                  ->orWhere('category_title', 'like', '%' . $search . '%');
            });
        }

        $documents = $query->paginate(20)->withQueryString();
        $groupedDocuments = AcademicDocument::groupByCategory($documents->getCollection(), 'Dokumen Akademik');

        return view('frontend.dokumen.index', compact('documents', 'groupedDocuments', 'search'));
    }
}
