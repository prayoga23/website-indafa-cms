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
                    <article class="am-article-card mb-5">
                        <img src="{{ $news->display_thumbnail_url }}"
                             class="am-article-hero-img"
                             alt="{{ $news->title }}"
                             onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">
                        <div class="am-article-body">
                            <div class="am-article-content">
                                {!! $news->content !!}
                            </div>

                            <div class="am-share">
                                <span class="am-share-label"><i class="bi bi-share me-1"></i>Bagikan artikel ini:</span>
                                <div class="am-share-btns">
                                    <a href="https://wa.me/?text={{ urlencode($news->title . ' ' . url()->current()) }}"
                                       target="_blank" rel="noopener" class="am-share-btn is-wa">
                                        <i class="bi bi-whatsapp"></i> WhatsApp
                                    </a>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(url()->current()) }}"
                                       target="_blank" rel="noopener" class="am-share-btn">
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

                    {{-- BERITA TERKAIT --}}
                    @if(isset($relatedNews) && $relatedNews->count() > 0)
                        <div class="related-news">
                            <span class="am-eyebrow">Baca Juga</span>
                            <h2 class="am-section-heading mb-4" style="font-size: clamp(1.4rem, 2vw, 1.75rem);">Berita Terkait</h2>
                            <div class="row g-4">
                                @foreach($relatedNews as $item)
                                    <div class="col-md-6 col-xl-4">
                                        <article class="am-card h-100">
                                            <a href="{{ $item->frontend_url }}" class="am-card-media">
                                                <img src="{{ $item->display_thumbnail_url }}"
                                                     alt="{{ $item->title }}" loading="lazy"
                                                     onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">
                                            </a>
                                            <div class="am-card-body">
                                                <div class="am-meta">
                                                    <span><i class="bi bi-calendar3"></i>{{ ($item->display_date ?? $item->created_at)->translatedFormat('d M Y') }}</span>
                                                </div>
                                                <h3 class="am-card-title">
                                                    <a href="{{ $item->frontend_url }}">{{ $item->title }}</a>
                                                </h3>
                                                <a href="{{ $item->frontend_url }}" class="am-card-link">
                                                    Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                                </a>
                                            </div>
                                        </article>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>

                {{-- SIDEBAR --}}
                <aside class="col-lg-4">

                    @if(isset($latestNews) && $latestNews->count() > 0)
                        <div class="am-side-card">
                            <h3 class="am-side-title">Berita Terbaru</h3>
                            <div class="am-side-list">
                                @foreach($latestNews as $item)
                                    <a href="{{ $item->frontend_url }}" class="am-side-item">
                                        <img src="{{ $item->display_thumbnail_url }}"
                                             alt="{{ $item->title }}" loading="lazy"
                                             onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">
                                        <div>
                                            <div class="am-side-item-title">{{ $item->title }}</div>
                                            <div class="am-side-date">{{ ($item->display_date ?? $item->created_at)->translatedFormat('d M Y') }}</div>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <div class="am-side-card">
                        <h3 class="am-side-title">Jelajahi Informasi</h3>
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('news.index') }}" class="am-btn-outline w-100 justify-content-start">
                                <i class="bi bi-newspaper"></i> Semua Berita
                            </a>
                            <a href="{{ route('frontend.informasi.pengumuman') }}" class="am-btn-outline w-100 justify-content-start">
                                <i class="bi bi-megaphone"></i> Pengumuman
                            </a>
                            <a href="{{ route('frontend.informasi.agenda') }}" class="am-btn-outline w-100 justify-content-start">
                                <i class="bi bi-calendar-event"></i> Agenda
                            </a>
                        </div>
                    </div>

                    <div class="am-cta am-pattern">
                        <div class="position-relative">
                            <h4>Penerimaan Mahasiswa Baru</h4>
                            <p>Bergabunglah bersama IAI Darul Falah Bondowoso dan raih masa depan gemilang berlandaskan ilmu dan iman.</p>
                            <a href="{{ route('frontend.akademik.pmb') }}" class="am-btn-gold w-100">
                                Daftar Sekarang <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                </aside>

            </div>
        </div>
    </section>
</div>
@endsection
