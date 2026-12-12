@extends('frontend.layouts.app')

@section('title', 'Pengumuman - ' . $data['name'])

@section('content')
<style>
    :root {
        --fac-color: {{ $data['color'] }};
    }
</style>

<!-- Page Header -->
<section class="page-header-banner" style="background: linear-gradient(135deg, {{ $data['color'] }}, #0f172a);">
    <div class="container text-center text-white">
        <span class="badge rounded-pill px-3 py-1 mb-3 text-uppercase fw-bold" style="background: rgba(255,255,255,0.2); letter-spacing: 0.1em;">Informasi Akademik</span>
        <h1 class="display-5 fw-bold mb-2">Pengumuman {{ $data['short_name'] }}</h1>
        <p class="lead opacity-75 mb-0 mx-auto" style="max-width: 600px;">Pemberitahuan resmi terkait jadwal akademik, registrasi, dan kebijakan {{ $data['name'] }}.</p>
    </div>
</section>

<!-- Pengumuman List -->
<section class="py-5 bg-premium-light">
    <div class="container py-3">
        @if(isset($announcements) && $announcements->count() > 0)
            <div class="row g-4">
                @foreach($announcements as $ann)
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm rounded-4 h-100 p-4 border-start border-4" style="border-color: {{ $data['color'] }} !important;">
                        <div class="d-flex justify-content-between align-items-center mb-3 gap-2">
                            <span class="badge rounded-pill px-3 py-2 text-white" style="background: var(--fac-color);">
                                <i class="bi bi-megaphone-fill me-1"></i> {{ $ann->scope_badge_label ?? $data['short_name'] }}
                            </span>
                            <span class="text-muted small"><i class="bi bi-calendar-event me-1"></i>{{ ($ann->display_date ?? $ann->created_at)->translatedFormat('d M Y') }}</span>
                        </div>
                        <h5 class="fw-bold mb-2">
                            <a href="{{ route('frontend.fakultas.pengumuman.detail', [$data['id'], $ann->slug]) }}" class="text-dark text-decoration-none">
                                {{ $ann->title }}
                            </a>
                        </h5>
                        <p class="text-muted small mb-4">
                            {{ Str::limit(strip_tags($ann->excerpt ?: $ann->content), 150) }}
                        </p>
                        <div class="mt-auto">
                            <a href="{{ route('frontend.fakultas.pengumuman.detail', [$data['id'], $ann->slug]) }}" class="btn btn-sm btn-outline-primary rounded-pill px-4">
                                Baca Pengumuman <i class="bi bi-arrow-right ms-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            @if(method_exists($announcements, 'links'))
                <div class="mt-5 d-flex justify-content-center">
                    {{ $announcements->links() }}
                </div>
            @endif
        @else
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center text-muted">
                <i class="bi bi-bell-slash fs-1 d-block mb-3 opacity-50"></i>
                <h5 class="fw-bold text-dark">Belum Ada Pengumuman</h5>
                <p class="mb-0 small">Belum ada pengumuman resmi untuk {{ $data['name'] }} saat ini.</p>
            </div>
        @endif
    </div>
</section>

@endsection
