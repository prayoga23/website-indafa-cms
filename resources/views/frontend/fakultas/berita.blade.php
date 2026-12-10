@extends('frontend.layouts.app')

@section('title', 'Berita - ' . $data['name'])

@section('content')
<style>
    :root {
        --fac-color: {{ $data['color'] }};
    }
</style>

<!-- Page Header -->
<section class="page-header-banner" style="background: linear-gradient(135deg, {{ $data['color'] }}, #0f172a);">
    <div class="container text-center text-white">
        <span class="badge rounded-pill px-3 py-1 mb-3 text-uppercase fw-bold" style="background: rgba(255,255,255,0.2); letter-spacing: 0.1em;">Publikasi &amp; Kegiatan</span>
        <h1 class="display-5 fw-bold mb-2">Berita {{ $data['short_name'] }}</h1>
        <p class="lead opacity-75 mb-0 mx-auto" style="max-width: 600px;">Kabar terbaru mengenai kegiatan akademik, kemahasiswaan, dan prestasi {{ $data['name'] }}.</p>
    </div>
</section>

<!-- News Grid -->
<section class="py-5 bg-premium-light">
    <div class="container py-3">
        @if(isset($news) && $news->count() > 0)
            <div class="row g-4">
                @foreach($news as $item)
                <div class="col-md-6 col-lg-4">
                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden">
                        @if($item->effective_thumbnail_url)
                            <img src="{{ $item->effective_thumbnail_url }}" class="card-img-top" alt="{{ $item->title }}" style="height: 220px; object-fit: cover;">
                        @else
                            <div class="d-flex align-items-center justify-content-center bg-light" style="height: 220px;">
                                <i class="bi bi-newspaper fs-1 text-muted"></i>
                            </div>
                        @endif
                        <div class="card-body p-4 d-flex flex-column">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                <span class="badge rounded-pill px-3 py-1 text-white" style="background: var(--fac-color); font-size: 0.72rem;">
                                    {{ $item->studyProgram->name ?? ($item->faculty->name ?? $data['short_name']) }}
                                </span>
                                <small class="text-muted"><i class="bi bi-calendar3 me-1"></i>{{ ($item->display_date ?? $item->created_at)->translatedFormat('d M Y') }}</small>
                            </div>
                            <h5 class="fw-bold mb-2">
                                <a href="{{ route('news.show', $item->slug) }}" class="text-dark text-decoration-none">
                                    {{ Str::limit($item->title, 70) }}
                                </a>
                            </h5>
                            <p class="text-muted small mb-3 flex-grow-1">
                                {{ Str::limit(strip_tags($item->content), 110) }}
                            </p>
                            <a href="{{ route('news.show', $item->slug) }}" class="fw-bold text-decoration-none mt-auto" style="color: var(--fac-color);">
                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if(method_exists($news, 'links'))
                <div class="mt-5 d-flex justify-content-center">
                    {{ $news->links() }}
                </div>
            @endif
        @else
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted">
                <i class="bi bi-newspaper fs-1 d-block mb-3 opacity-50"></i>
                <h5 class="fw-bold text-dark">Belum Ada Berita</h5>
                <p class="mb-0 small">Belum ada berita terbaru untuk {{ $data['name'] }} saat ini.</p>
            </div>
        @endif
    </div>
</section>

@endsection
