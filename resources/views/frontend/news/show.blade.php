@extends('frontend.layouts.app')

@section('title', $news->title . ' — IAI Darul Falah Bondowoso')

@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($news->content), 160))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/almusthofa-news.css') }}">
@endpush

@section('content')
<div class="am-news">

    {{-- ═══════════════════════════════════════════════
         PAGE BANNER (Judul Artikel)
         ════════════════════════════════════════════════ --}}
    <section class="am-page-banner am-pattern">
        <div class="container">
            <div class="am-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a> <span class="mx-2">/</span>
                <a href="{{ route('news.index') }}">Berita</a> <span class="mx-2">/</span>
                <span>Detail</span>
            </div>
            <span class="am-badge-gold mb-3">{{ $news->studyProgram->name ?? ($news->faculty->name ?? 'Berita') }}</span>
            <h1 style="max-width: 900px;">{{ $news->title }}</h1>
            <div class="am-meta" style="color: rgba(255,255,255,0.7); margin-top: 0.75rem; margin-bottom: 0;">
                <span><i class="bi bi-person"></i>{{ $news->user->name ?? 'Tim Humas' }}</span>
                <span><i class="bi bi-calendar3"></i>{{ ($news->display_date ?? $news->created_at)->translatedFormat('d F Y') }}</span>
                <span><i class="bi bi-eye"></i>{{ $news->views ?? 0 }} kali dibaca</span>
            </div>
        </div>
    </section>

    <section class="am-section">
        <div class="container">
            <div class="row g-4 g-lg-5">

                {{-- KONTEN UTAMA --}}
                <div class="col-lg-8">
                    <article class="am-article-card">
                        <img src="{{ $news->display_thumbnail_url }}"
                             class="am-article-hero-img"
                             alt="{{ $news->title }}"
                             onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">
                        <div class="am-article-body">
                            <div class="am-article-content">
                                {!! $news->content !!}
                            </div>

                            <div class="am-share">
                                <span class="am-share-label">Bagikan artikel ini:</span>
                                <div class="am-share-btns">
                                    <a href="https://wa.me/?text={{ urlencode($news->title . ' ' . url()->current()) }}"
                                       target="_blank" rel="noopener" class="am-share-btn is-wa">
                                        <i class="bi bi-whatsapp"></i> WhatsApp
                                    </a>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                       target="_blank" rel="noopener" class="am-share-btn is-fb">
                                        <i class="bi bi-facebook"></i> Facebook
                                    </a>
                                    <button type="button" class="am-share-btn"
                                            onclick="navigator.clipboard.writeText(window.location.href);this.innerHTML='<i class=\'bi bi-check2\'></i> Tersalin';">
                                        <i class="bi bi-link-45deg"></i> Salin Tautan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </article>
                </div>

                {{-- SIDEBAR --}}
                @include('frontend.components.news_detail_sidebar')

            </div>
        </div>
    </section>
</div>
@endsection
