@extends('frontend.layouts.app')

@section('title', 'Berita — IAI Darul Falah Bondowoso')

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/almusthofa-news.css') }}">
@endpush

@section('content')
<div class="am-news">

    {{-- PAGE BANNER --}}
    <section class="am-page-banner am-pattern">
        <div class="container">
            <div class="am-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a> <span class="mx-2">/</span> <span>Berita</span>
            </div>
            <span class="am-badge-glass"><i class="bi bi-newspaper"></i> Ruang Informasi</span>
            <h1>Berita Kampus</h1>
            <p class="am-banner-lead">Informasi resmi dan seputar kegiatan terbaru di lingkungan civitas akademika IAI Darul Falah Bondowoso.</p>
        </div>
    </section>

    <section class="am-section">
        <div class="container">
            <div class="row g-4">
                @forelse($news as $item)
                    <div class="col-md-6 col-lg-4">
                        <article class="am-card h-100">
                            <a href="{{ $item->frontend_url }}" class="am-card-media">
                                <span class="am-card-badge">Berita</span>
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
                                <p class="am-card-excerpt">{{ \Illuminate\Support\Str::limit(strip_tags($item->content), 130) }}</p>
                                <a href="{{ $item->frontend_url }}" class="am-card-link">
                                    Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                </a>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="am-empty">
                            <i class="bi bi-newspaper"></i>
                            <h4 class="h5 mb-2">Belum ada berita</h4>
                            <p class="mb-0">Belum ada berita yang dipublikasikan saat ini.</p>
                        </div>
                    </div>
                @endforelse
            </div>

            @if($news->hasPages())
                <div class="d-flex justify-content-center mt-5">
                    {{ $news->links() }}
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
