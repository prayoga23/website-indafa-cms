@extends('frontend.layouts.app')

@section('title', $news->title . ' - ' . $data['name'])

@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($news->content), 160))

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/css/almusthofa-news.css') }}">
@endpush

@section('content')
<div class="am-news">

    <section class="am-page-banner am-pattern">
        <div class="container">
            <div class="am-breadcrumb">
                <a href="{{ route('home') }}">Beranda</a> <span class="mx-2">/</span>
                <a href="{{ route('frontend.fakultas.index', $data['id']) }}">{{ $data['short_name'] }}</a> <span class="mx-2">/</span>
                <a href="{{ route('frontend.fakultas.berita', $data['id']) }}">Berita</a> <span class="mx-2">/</span>
                <span>Detail</span>
            </div>
            <span class="am-badge-gold mb-3">{{ $news->studyProgram->name ?? ($news->faculty->name ?? $data['short_name']) }}</span>
            <h1 style="max-width: 900px;">{{ $news->title }}</h1>
            <div class="am-meta" style="color: rgba(255,255,255,0.7); margin-top: 0.75rem; margin-bottom: 0;">
                <span><i class="bi bi-calendar3"></i>{{ ($news->display_date ?? $news->created_at)->translatedFormat('d F Y') }}</span>
                <span><i class="bi bi-tag"></i>{{ $data['name'] }}</span>
            </div>
        </div>
    </section>

    <section class="am-section">
        <div class="container">
            <div class="row g-4 justify-content-center">
                <div class="col-lg-9">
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
                                </div>
                            </div>

                            <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mt-4 pt-3" style="border-top: 1px solid var(--am-line);">
                                <a href="{{ route('frontend.fakultas.berita', $data['id']) }}" class="am-btn-emerald">
                                    <i class="bi bi-arrow-left"></i> Kembali ke Berita {{ $data['short_name'] }}
                                </a>
                                @if($news->resolveProdiCode())
                                    <a href="{{ route('frontend.prodi.berita.detail', [$news->resolveProdiCode(), $news->slug]) }}" class="am-btn-outline">
                                        Buka di Portal Prodi <i class="bi bi-arrow-right"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>

                    @if(isset($relatedNews) && $relatedNews->count() > 0)
                        <div class="mt-5">
                            <span class="am-eyebrow">Baca Juga</span>
                            <h2 class="am-section-heading mb-4" style="font-size: clamp(1.4rem, 2vw, 1.75rem);">Berita {{ $data['short_name'] }} Lainnya</h2>
                            <div class="row g-4">
                                @foreach($relatedNews as $item)
                                    <div class="col-md-4">
                                        <article class="am-card h-100">
                                            <a href="{{ route('frontend.fakultas.berita.detail', [$data['id'], $item->slug]) }}" class="am-card-media">
                                                <img src="{{ $item->display_thumbnail_url }}"
                                                     alt="{{ $item->title }}" loading="lazy"
                                                     onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">
                                            </a>
                                            <div class="am-card-body">
                                                <div class="am-meta">
                                                    <span><i class="bi bi-calendar3"></i>{{ ($item->display_date ?? $item->created_at)->translatedFormat('d M Y') }}</span>
                                                </div>
                                                <h3 class="am-card-title">
                                                    <a href="{{ route('frontend.fakultas.berita.detail', [$data['id'], $item->slug]) }}">{{ Str::limit($item->title, 65) }}</a>
                                                </h3>
                                                <a href="{{ route('frontend.fakultas.berita.detail', [$data['id'], $item->slug]) }}" class="am-card-link">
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
            </div>
        </div>
    </section>
</div>
@endsection
