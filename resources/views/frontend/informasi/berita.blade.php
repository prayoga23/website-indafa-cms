@extends('frontend.layouts.app')

@section('title', 'Berita & Artikel — IAI Darul Falah Bondowoso')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/almusthofa-news.css') }}">
@endpush

@section('content')
<div class="am-news">

    {{-- ═══════════════════════════════════════════════
         PAGE BANNER
         ════════════════════════════════════════════════ --}}
    <section class="am-page-banner am-pattern">
        <div class="container">
            <div class="am-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a> <span class="mx-2">/</span> <span>Berita</span>
            </div>
            <span class="am-badge-glass"><i class="bi bi-newspaper"></i> Kabar Terkini</span>
            <h1>Berita &amp; Artikel</h1>
            <p class="am-banner-lead">Kabar terkini seputar kegiatan, prestasi, dan pengumuman resmi Institut Agama Islam Darul Falah Bondowoso.</p>
        </div>
    </section>

    <section class="am-section">
        <div class="container">

            {{-- ═══════════════════════════════════════════════
                 TOOLBAR: KATEGORI & PENCARIAN
                 ════════════════════════════════════════════════ --}}
            @php
                $activeCategory = request('category', 'Semua Kategori');
                $categories = ['Semua Kategori', 'Akademik', 'Prestasi', 'Kegiatan'];
            @endphp
            <div class="am-toolbar">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-8">
                        <div class="am-pill-group">
                            @foreach ($categories as $cat)
                                <a href="{{ route('frontend.informasi.berita', array_merge(request()->except(['category', 'page']), $cat === 'Semua Kategori' ? [] : ['category' => $cat])) }}"
                                   class="am-pill {{ $activeCategory === $cat ? 'am-pill-active' : '' }}">
                                    {{ $cat }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <form action="{{ route('frontend.informasi.berita') }}" method="GET" class="d-flex gap-2">
                            @if (request('category'))
                                <input type="hidden" name="category" value="{{ request('category') }}">
                            @endif
                            <input type="text" name="search" value="{{ request('search') }}"
                                   class="form-control rounded-pill px-3"
                                   placeholder="Cari berita..." aria-label="Cari berita">
                            <button type="submit" class="am-btn-emerald px-3" aria-label="Cari">
                                <i class="bi bi-search"></i>
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════
                 FEATURED / BERITA UTAMA (halaman pertama saja)
                 ════════════════════════════════════════════════ --}}
            @if($featuredNews && (!request()->has('page') || request()->page == 1))
                <article class="am-featured mb-5">
                    <div class="am-featured-media">
                        <span class="am-featured-badge">Berita Utama</span>
                        <a href="{{ $featuredNews->frontend_url }}">
                            <img src="{{ $featuredNews->display_thumbnail_url }}"
                                 alt="{{ $featuredNews->title }}"
                                 onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">
                        </a>
                    </div>
                    <div class="am-featured-content">
                        <div class="am-meta">
                            <span><i class="bi bi-calendar3"></i>{{ ($featuredNews->display_date ?? $featuredNews->created_at)->translatedFormat('d F Y') }}</span>
                            <span><i class="bi bi-person"></i>{{ $featuredNews->user->name ?? 'Admin' }}</span>
                        </div>
                        <h2 class="am-featured-title">
                            <a href="{{ $featuredNews->frontend_url }}">{{ $featuredNews->title }}</a>
                        </h2>
                        <p class="am-featured-excerpt">{{ Str::limit(strip_tags($featuredNews->content), 260, '...') }}</p>
                        <div>
                            <a href="{{ $featuredNews->frontend_url }}" class="am-btn-gold">
                                Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </article>
            @endif

            {{-- ═══════════════════════════════════════════════
                 HEADING ARTIKEL TERBARU
                 ════════════════════════════════════════════════ --}}
            <div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
                <div>
                    <span class="am-eyebrow">Informasi</span>
                    <h2 class="am-section-heading">Artikel &amp; Berita Terbaru</h2>
                </div>
            </div>

            {{-- ═══════════════════════════════════════════════
                 GRID BERITA REGULER
                 ════════════════════════════════════════════════ --}}
            <div class="row g-4">
                @forelse($regularNews as $news)
                    @php
                        $cleanContent = Str::lower($news->content . $news->title);
                        $badgeLabel = 'Info';
                        if (Str::contains($cleanContent, ['akademik', 'kuliah', 'siakad'])) $badgeLabel = 'Akademik';
                        elseif (Str::contains($cleanContent, ['kunjungan', 'simposium', 'kegiatan', 'praktik'])) $badgeLabel = 'Kegiatan';
                        elseif (Str::contains($cleanContent, ['juara', 'prestasi', 'penghargaan'])) $badgeLabel = 'Prestasi';
                    @endphp
                    <div class="col-md-6 col-lg-4">
                        <article class="am-card h-100">
                            <a href="{{ $news->frontend_url }}" class="am-card-media">
                                <span class="am-card-badge">{{ $badgeLabel }}</span>
                                <img src="{{ $news->display_thumbnail_url }}"
                                     alt="{{ $news->title }}" loading="lazy"
                                     onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">
                            </a>
                            <div class="am-card-body">
                                <div class="am-meta">
                                    <span><i class="bi bi-calendar3"></i>{{ ($news->display_date ?? $news->created_at)->translatedFormat('d M Y') }}</span>
                                </div>
                                <h3 class="am-card-title">
                                    <a href="{{ $news->frontend_url }}">{{ $news->title }}</a>
                                </h3>
                                <p class="am-card-excerpt">{{ Str::limit(strip_tags($news->content), 130, '...') }}</p>
                                <a href="{{ $news->frontend_url }}" class="am-card-link">
                                    Selengkapnya <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="am-empty">
                            <i class="bi bi-newspaper"></i>
                            <h4 class="h5 mb-2">Belum ada berita</h4>
                            <p class="mb-3">Tidak ada artikel atau berita yang ditemukan.</p>
                            <a href="{{ route('frontend.informasi.berita') }}" class="am-btn-outline">Reset Filter</a>
                        </div>
                    </div>
                @endforelse
            </div>

            {{-- ═══════════════════════════════════════════════
                 PAGINATION
                 ════════════════════════════════════════════════ --}}
            @if($regularNews->hasPages())
                <nav class="mt-5" aria-label="Navigasi halaman berita">
                    <ul class="am-pagination">
                        <li class="am-page-item {{ $regularNews->onFirstPage() ? 'disabled' : '' }}">
                            <a class="am-page-link" href="{{ $regularNews->previousPageUrl() ?? '#' }}" aria-label="Sebelumnya">
                                <i class="bi bi-chevron-left"></i>
                            </a>
                        </li>
                        @foreach ($regularNews->getUrlRange(1, $regularNews->lastPage()) as $page => $url)
                            <li class="am-page-item {{ $page == $regularNews->currentPage() ? 'active' : '' }}">
                                <a class="am-page-link" href="{{ $url }}">{{ $page }}</a>
                            </li>
                        @endforeach
                        <li class="am-page-item {{ $regularNews->hasMorePages() ? '' : 'disabled' }}">
                            <a class="am-page-link" href="{{ $regularNews->nextPageUrl() ?? '#' }}" aria-label="Berikutnya">
                                <i class="bi bi-chevron-right"></i>
                            </a>
                        </li>
                    </ul>
                </nav>
            @endif

        </div>
    </section>
</div>
@endsection
