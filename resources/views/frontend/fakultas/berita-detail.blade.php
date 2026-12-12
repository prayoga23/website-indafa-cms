@extends('frontend.layouts.app')

@section('title', $news->title . ' - ' . $data['name'])

@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($news->content), 160))

@section('content')
<style>
    :root {
        --fac-color: {{ $data['color'] }};
    }
    .fac-detail-content img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin: 1rem 0;
    }
</style>

<section class="py-5 text-white" style="background: {{ $data['bg_gradient'] }}; padding-top: 8rem !important;">
    <div class="container text-center py-4" style="max-width: 900px;">
        <span class="badge rounded-pill px-3 py-2 mb-3 text-uppercase fw-semibold" style="background: rgba(255,255,255,0.16); letter-spacing: 1px;">
            {{ $data['name'] }}
        </span>
        <h1 class="fw-bold mb-3" style="font-size: clamp(1.75rem, 3vw, 2.75rem); line-height: 1.25;">
            {{ $news->title }}
        </h1>
        <div class="d-flex align-items-center justify-content-center gap-3 flex-wrap text-white-50 small">
            <span>
                <i class="bi bi-calendar3 me-1 text-warning"></i>
                {{ ($news->display_date ?? $news->created_at)->translatedFormat('d F Y') }}
            </span>
            <span>&bull;</span>
            <span>
                <i class="bi bi-tag me-1 text-warning"></i>
                {{ $news->studyProgram->name ?? ($news->faculty->name ?? $data['short_name']) }}
            </span>
        </div>
    </div>
</section>

<section class="py-5 bg-premium-light">
    <div class="container py-3">
        <div class="row g-4 justify-content-center">
            <div class="col-lg-9">
                <article class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <div class="main-news-img mb-4">
                        <img src="{{ $news->display_thumbnail_url }}"
                             class="img-fluid w-100 rounded-3 border"
                             style="max-height: 480px; object-fit: cover;"
                             alt="{{ $news->title }}"
                             onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">
                    </div>

                    <div class="fac-detail-content fs-6 lh-lg text-secondary" style="text-align: justify;">
                        {!! $news->content !!}
                    </div>

                    <div class="border-top mt-5 pt-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <a href="{{ route('frontend.fakultas.berita', $data['id']) }}"
                           class="btn btn-sm text-white rounded-pill px-4 py-2 fw-semibold"
                           style="background-color: var(--fac-color);">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Berita {{ $data['short_name'] }}
                        </a>
                        @if($news->resolveProdiCode())
                            <a href="{{ route('frontend.prodi.berita.detail', [$news->resolveProdiCode(), $news->slug]) }}"
                               class="btn btn-sm btn-outline-secondary rounded-pill px-4 py-2 fw-semibold">
                                Buka di Portal Prodi <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        @endif
                    </div>
                </article>

                @if(isset($relatedNews) && $relatedNews->count() > 0)
                    <div class="mt-5">
                        <h4 class="fw-bold mb-4" style="color: var(--fac-color);">Berita {{ $data['short_name'] }} Lainnya</h4>
                        <div class="row g-4">
                            @foreach($relatedNews as $item)
                                <div class="col-md-4">
                                    <div class="card border-0 shadow-sm rounded-4 h-100 overflow-hidden bg-white">
                                        <img src="{{ $item->display_thumbnail_url }}"
                                             class="card-img-top"
                                             style="height: 170px; object-fit: cover;"
                                             alt="{{ $item->title }}"
                                             onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">
                                        <div class="card-body p-3 d-flex flex-column">
                                            <small class="text-muted mb-1">
                                                <i class="bi bi-calendar3 me-1"></i>
                                                {{ ($item->display_date ?? $item->created_at)->translatedFormat('d M Y') }}
                                            </small>
                                            <h6 class="fw-bold mb-3" style="color: var(--fac-color);">
                                                {{ Str::limit($item->title, 65) }}
                                            </h6>
                                            <a href="{{ route('frontend.fakultas.berita.detail', [$data['id'], $item->slug]) }}"
                                               class="btn btn-sm text-white rounded-pill mt-auto fw-semibold"
                                               style="background-color: var(--fac-color);">
                                                Baca Selengkapnya <i class="bi bi-arrow-right ms-1"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
