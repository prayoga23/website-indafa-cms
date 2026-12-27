@extends('frontend.layouts.app')

@section('title', $news->title . ' - ' . $data['name'])

@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($news->content), 160))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/almusthofa-news.css') }}">
@endpush

@section('content')
<div class="am-news">

    <section class="am-page-banner am-pattern prodi-am-banner">
        <div class="container">
            <div class="am-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a> <span class="mx-2">/</span>
                <a href="{{ route('frontend.prodi.index', $data['id']) }}">Prodi {{ strtoupper($data['id']) }}</a> <span class="mx-2">/</span>
                <a href="{{ route('frontend.prodi.berita', $data['id']) }}">Berita</a> <span class="mx-2">/</span>
                <span>Detail</span>
            </div>
            <span class="am-badge-gold mb-3">{{ $news->studyProgram->name ?? ($news->faculty->name ?? 'Info Prodi') }}</span>
            <h1 style="max-width: 900px;">{{ $news->title }}</h1>
            <div class="am-meta" style="color: rgba(255,255,255,0.7); margin-top: 0.75rem; margin-bottom: 0;">
                <span><i class="bi bi-calendar3"></i>{{ ($news->display_date ?? $news->created_at)->translatedFormat('d F Y') }}</span>
                <span><i class="bi bi-tag"></i>{{ $data['name'] }}</span>
            </div>
        </div>
    </section>

    <section class="am-section">
        <div class="container">
            <div class="row g-4 g-lg-5">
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

                @include('frontend.components.news_detail_sidebar', [
                    'itemUrlResolver' => fn($item) => route('frontend.prodi.berita.detail', [$data['id'], $item->slug]),
                ])
            </div>
        </div>
    </section>
</div>
@endsection
