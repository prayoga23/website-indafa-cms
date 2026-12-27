<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use App\Models\StudyProgram;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::published()
            ->with(['faculty', 'studyProgram'])
            ->latestPublished()
            ->paginate(9);

        return view(
            'frontend.news.index',
            compact('news')
        );
    }

    public function show($slug)
    {
        $news = News::with(['faculty', 'studyProgram', 'user'])
            ->where('slug', $slug)
            ->firstOrFail();

        $latestNews = News::published()
            ->with(['faculty', 'studyProgram'])
            ->latestPublished()
            ->where('id', '!=', $news->id)
            ->take(5)
            ->get();

        $relatedNews = News::published()
            ->with(['faculty', 'studyProgram'])
            ->where('id', '!=', $news->id)
            ->latestPublished()
            ->take(3)
            ->get();

        $categoryStats = collect([
            [
                'label' => 'Berita Kampus',
                'count' => News::published()->whereNull('study_program_id')->count(),
                'url' => route('frontend.informasi.berita'),
            ],
        ])->merge(
            StudyProgram::orderBy('id')->get()->map(function ($sp) {
                $code = strtolower((string) ($sp->code ?: $sp->slug));
                return [
                    'label' => $sp->name,
                    'count' => News::published()->where('study_program_id', $sp->id)->count(),
                    'url' => in_array($code, ['hki', 'hes', 'mbs', 'ekos', 'pai'], true)
                        ? route('frontend.prodi.berita', $code)
                        : route('frontend.informasi.berita'),
                ];
            })
        );

        return view(
            'frontend.news.show',
            compact(
                'news',
                'latestNews',
                'relatedNews',
                'categoryStats'
            )
        );
    }
}
