@extends('frontend.layouts.app')

@section('title', $announcement->title . ' - ' . $data['name'])

@section('content')
<style>
    :root {
        --pro-color: {{ $data['color'] }};
    }
    @media print { header, footer, .no-print, .col-lg-4 { display: none !important; } .col-lg-8 { width: 100% !important; } }
    .announcement-body img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
        margin: 15px 0;
    }
</style>

<section class="page-hero prodi-page-hero text-white">
    <div class="container text-center py-3">
        <span class="badge rounded-pill px-3 py-2 mb-2 text-uppercase fw-semibold" style="background: rgba(255,255,255,0.16); letter-spacing: 1px;">
            {{ $data['name'] }}
        </span>
        <h1 class="fw-bold text-uppercase fs-2 mb-0">Pengumuman Resmi</h1>
    </div>
</section>

<section class="py-5 bg-premium-light">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card border-0 shadow-sm rounded-4 p-4 p-md-5 bg-white">
                    <div class="d-flex align-items-center gap-3 text-muted small mb-3 flex-wrap border-bottom pb-3">
                        <span class="badge rounded-pill px-3 py-1 text-white" style="background-color: var(--pro-color);">
                            {{ $announcement->scope_badge_label }}
                        </span>
                        <span>
                            <i class="bi bi-calendar3 text-warning me-1"></i>
                            {{ ($announcement->display_date ?? $announcement->created_at)->translatedFormat('d F Y') }}
                        </span>
                        <span>
                            <i class="bi bi-eye text-warning me-1"></i>
                            {{ $announcement->views ?? 0 }} Kali Dilihat
                        </span>
                    </div>

                    <h2 class="fw-bold mb-4 lh-base" style="color: var(--pro-color);">{{ $announcement->title }}</h2>

                    <div class="announcement-body text-secondary lh-lg" style="text-align: justify;">
                        {!! $announcement->content !!}
                    </div>

                    <div class="border-top mt-5 pt-4 d-flex flex-wrap align-items-center justify-content-between gap-2 no-print">
                        <a href="{{ route('frontend.prodi.pengumuman', $data['id']) }}"
                           class="btn btn-sm text-white rounded-pill px-4 py-2 fw-semibold"
                           style="background-color: var(--pro-color);">
                            <i class="bi bi-arrow-left me-1"></i> Kembali ke Pengumuman {{ strtoupper($data['id']) }}
                        </a>

                        @if(!empty($announcement->download_url))
                            <a href="{{ $announcement->download_url }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="btn btn-sm text-white rounded-pill px-4 py-2 fw-semibold"
                               style="background-color: #f97316;">
                                <i class="bi bi-download me-1"></i> Download Pengumuman
                            </a>
                        @else
                            <button type="button"
                                    onclick="window.print()"
                                    class="btn btn-sm text-white rounded-pill px-4 py-2 fw-semibold border-0"
                                    style="background-color: #f97316;">
                                <i class="bi bi-download me-1"></i> Download Pengumuman
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card border-0 shadow-sm rounded-4 p-4 bg-white sticky-top" style="top: 100px; z-index: 4;">
                    <h5 class="fw-bold mb-3 pb-2 border-bottom" style="color: var(--pro-color);">
                        <i class="bi bi-info-circle text-warning me-2"></i>Pengumuman Terbaru
                    </h5>

                    <div class="d-flex flex-column gap-3">
                        @forelse($latestAnnouncements as $latest)
                            <a href="{{ route('frontend.prodi.pengumuman.detail', [$data['id'], $latest->slug]) }}" class="text-decoration-none">
                                <div class="p-2 rounded-3 hover-bg-light">
                                    <div class="text-muted small mb-1" style="font-size: 0.75rem;">
                                        <i class="bi bi-calendar3 text-warning me-1"></i>
                                        {{ ($latest->display_date ?? $latest->created_at)->translatedFormat('d M Y') }}
                                    </div>
                                    <h6 class="fw-bold mb-0 small" style="color: var(--pro-color);">
                                        {{ $latest->title }}
                                    </h6>
                                </div>
                            </a>
                        @empty
                            <p class="text-muted small mb-0">Tidak ada pengumuman terbaru lainnya.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
