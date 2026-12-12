<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;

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

        return view(
            'frontend.news.show',
            compact(
                'news',
                'latestNews',
                'relatedNews'
            )
        );
    }
}
