@extends('frontend.layouts.app')

@section('title', 'Berita - ' . $data['name'])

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
                <span>Berita</span>
            </div>
            <span class="am-badge-glass"><i class="bi bi-newspaper"></i> {{ $data['name'] }}</span>
            <h1>Berita &amp; Kegiatan</h1>
            <p class="am-banner-lead">Kabar terbaru mengenai kegiatan akademik, kemahasiswaan, dan prestasi Program Studi {{ $data['name'] }}.</p>
        </div>
    </section>

    <section class="am-section">
        <div class="container">
            @if(isset($news) && $news->count() > 0)
                <div class="row g-4">
                    @foreach($news as $item)
                        <div class="col-md-6 col-lg-4">
                            <article class="am-card h-100">
                                <a href="{{ route('frontend.prodi.berita.detail', [$data['id'], $item->slug]) }}" class="am-card-media">
                                    <span class="am-card-badge">{{ $item->studyProgram->name ?? 'Info Prodi' }}</span>
                                    <img src="{{ $item->display_thumbnail_url }}"
                                         alt="{{ $item->title }}" loading="lazy"
                                         onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">
                                </a>
                                <div class="am-card-body">
                                    <div class="am-meta">
                                        <span><i class="bi bi-calendar3"></i>{{ \Carbon\Carbon::parse($item->display_date ?? $item->created_at)->translatedFormat('d F Y') }}</span>
                                    </div>
                                    <h3 class="am-card-title">
                                        <a href="{{ route('frontend.prodi.berita.detail', [$data['id'], $item->slug]) }}">{{ Str::limit($item->title, 70) }}</a>
                                    </h3>
                                    <p class="am-card-excerpt">{{ Str::limit(strip_tags($item->content), 120) }}</p>
                                    <a href="{{ route('frontend.prodi.berita.detail', [$data['id'], $item->slug]) }}" class="am-card-link">
                                        Baca Selengkapnya <i class="bi bi-arrow-right"></i>
                                    </a>
                                </div>
                            </article>
                        </div>
                    @endforeach
                </div>

                @if($news->hasPages())
                    <div class="mt-5 d-flex justify-content-center">
                        {{ $news->links() }}
                    </div>
                @endif
            @else
                <div class="am-empty">
                    <i class="bi bi-newspaper"></i>
                    <h4 class="h5 mb-2">Belum Ada Berita</h4>
                    <p class="mb-0">Belum ada berita atau kegiatan yang dipublikasikan untuk {{ $data['name'] }}.</p>
                </div>
            @endif
        </div>
    </section>
</div>
@endsection
