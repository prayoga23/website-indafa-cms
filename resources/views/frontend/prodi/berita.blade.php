@extends('frontend.layouts.app')

@section('title', 'Berita - ' . $data['name'])

@section('content')
<style>
    :root {
        --pro-color: {{ $data['color'] }};
    }
    .prodi-news-card {
        background: #ffffff;
        border-radius: 1rem;
        overflow: hidden;
        transition: transform 0.25s ease, box-shadow 0.25s ease;
    }
    .prodi-news-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 14px 28px rgba(0, 0, 0, 0.09) !important;
    }
    .prodi-news-thumb {
        height: 210px;
        overflow: hidden;
        position: relative;
        background: #f1f5f9;
    }
    .prodi-news-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.4s ease;
    }
    .prodi-news-card:hover .prodi-news-thumb img {
        transform: scale(1.05);
    }
</style>

<section class="page-hero" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1200&auto=format&fit=crop') no-repeat center center; background-size: cover;">
    <div class="container text-center text-white mt-5">
        <h5 class="text-gold text-uppercase fw-semibold tracking-wider">{{ $data['name'] }}</h5>
        <h1 class="display-4 fw-bold text-uppercase">Berita &amp; Kegiatan</h1>
    </div>
</section>

<section class="py-5 bg-premium-light">
    <div class="container py-3">
        @if(isset($news) && $news->count() > 0)
            <div class="row g-4">
                @foreach($news as $item)
                    <div class="col-md-6 col-lg-4">
                        <div class="prodi-news-card border-0 shadow-sm h-100 d-flex flex-column">
                            <div class="prodi-news-thumb">
                                <span class="badge position-absolute top-0 start-0 m-3 rounded-pill px-3 py-1 small text-white" style="background-color: var(--pro-color); z-index: 2;">
                                    {{ $item->studyProgram->name ?? 'Info Prodi' }}
                                </span>
                                @if($item->effective_thumbnail_url)
                                    <img src="{{ $item->effective_thumbnail_url }}"
                                         alt="{{ $item->title }}"
                                         onerror="this.onerror=null;this.src='{{ asset('assets/img/blog-1.jpg') }}';">
                                @else
                                    <img src="{{ asset('assets/img/blog-1.jpg') }}" alt="{{ $item->title }}">
                                @endif
                            </div>
                            <div class="d-flex flex-column p-4 flex-grow-1">
                                <span class="text-muted small mb-2">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ \Carbon\Carbon::parse($item->display_date ?? $item->created_at)->translatedFormat('d F Y') }}
                                </span>
                                <h5 class="fw-bold mb-3 text-dark-green" style="line-height: 1.4;">{{ $item->title }}</h5>
                                <p class="text-secondary small mb-4 flex-grow-1">
                                    {{ Str::limit(strip_tags($item->content), 120) }}
                                </p>
                                <a href="{{ route('news.show', $item->slug) }}"
                                   class="btn btn-sm text-white mt-auto w-100 fw-semibold py-2"
                                   style="background-color: var(--pro-color); border-radius: 50px;">
                                    Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($news->hasPages())
                <div class="mt-5 d-flex justify-content-center">
                    {{ $news->links() }}
                </div>
            @endif
        @else
            <div class="bg-white rounded-4 shadow-sm p-5 text-center border">
                <i class="bi bi-newspaper display-4 text-muted d-block mb-3"></i>
                <h5 class="fw-bold text-dark">Belum Ada Berita</h5>
                <p class="text-muted mb-0">Belum ada berita atau kegiatan yang dipublikasikan untuk {{ $data['name'] }}.</p>
            </div>
        @endif
    </div>
</section>
@endsection
