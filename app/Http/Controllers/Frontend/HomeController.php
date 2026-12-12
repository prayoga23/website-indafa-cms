<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use App\Models\Announcement;
use App\Models\Banner;
use App\Models\CampusStatistic;
use App\Models\News;
use App\Models\WelcomeMessage;

class HomeController extends Controller
{
    public function index()
    {
        $banners = Banner::latest()->get();

        // 1. Ambil data sambutan ketua prodi / rektor
        $sambutan = WelcomeMessage::first();

        // 2. Ambil 1 berita utama terbaru yang berstatus publish
        $featuredNews = News::published()
            ->with(['faculty', 'studyProgram'])
            ->latestPublished()
            ->first();

        // 3. Ambil 4 berita terbaru lainnya (kecuali berita utama)
        $featuredId = $featuredNews ? $featuredNews->id : null;
        $news = News::published()
            ->with(['faculty', 'studyProgram'])
            ->when($featuredId, fn ($q) => $q->where('id', '!=', $featuredId))
            ->latestPublished()
            ->take(4)
            ->get();

        // 4. Ambil 6 agenda terdekat berdasarkan kolom 'event_date'
        $agendas = Agenda::where('event_date', '>=', now()->toDateString())
            ->orderBy('event_date', 'asc')
            ->take(6)
            ->get();

        // 5. Ambil 4 pengumuman terbaru
        $announcements = Announcement::published()
            ->with(['faculty', 'studyProgram'])
            ->latestPublished()
            ->take(4)
            ->get();

        // 6. Ambil data statistik kampus
        $stats = CampusStatistic::first();

        return view('frontend.home.index', compact(
            'banners',
            'sambutan',
            'featuredNews',
            'news',
            'agendas',
            'announcements',
            'stats'
        ));
    }
}
