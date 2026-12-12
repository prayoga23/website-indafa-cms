@extends('frontend.layouts.app')

@section('title', 'Pengumuman - ' . $data['name'])

@section('content')
<style>
    :root {
        --pro-color: {{ $data['color'] }};
    }
</style>

<section class="page-hero" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)), url('https://images.unsplash.com/photo-1523050854058-8df90110c9f1?q=80&w=1200&auto=format&fit=crop') no-repeat center center; background-size: cover;">
    <div class="container text-center text-white mt-5">
        <h5 class="text-gold text-uppercase fw-semibold tracking-wider">{{ $data['name'] }}</h5>
        <h1 class="display-4 fw-bold text-uppercase">Pengumuman</h1>
    </div>
</section>

<section class="py-5 bg-premium-light">
    <div class="container py-3">
        @if(isset($announcements) && $announcements->count() > 0)
            <div class="row g-4">
                @foreach($announcements as $item)
                    <div class="col-md-6">
                        <div class="info-card p-4 border-0 shadow-sm bg-white rounded-4 h-100 d-flex flex-column" style="border-left: 5px solid var(--pro-color) !important;">
                            <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
                                <span class="badge bg-gold rounded-pill px-3 py-1.5 small text-white" style="background-color:#cca43b !important;">
                                    <i class="bi bi-calendar3 me-1"></i>
                                    {{ \Carbon\Carbon::parse($item->display_date ?? $item->created_at)->translatedFormat('d F Y') }}
                                </span>
                                <span class="text-muted small fw-bold text-uppercase">{{ $item->scope_badge_label }}</span>
                            </div>
                            <h5 class="fw-bold mb-2 text-dark-green">{{ $item->title }}</h5>
                            <p class="text-secondary small mb-3 flex-grow-1">
                                {{ $item->excerpt ?: Str::limit(strip_tags($item->content), 140) }}
                            </p>
                            <div class="mt-auto">
                                <a href="{{ route('frontend.prodi.pengumuman.detail', [$data['id'], $item->slug]) }}"
                                   class="btn btn-sm text-white px-3 py-2 fw-semibold"
                                   style="background-color: var(--pro-color); border-radius:50px;">
                                    <i class="bi bi-file-text me-1"></i> Lihat Pengumuman Lengkap
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            @if($announcements->hasPages())
                <div class="mt-5 d-flex justify-content-center">
                    {{ $announcements->links() }}
                </div>
            @endif
        @else
            <div class="bg-white rounded-4 shadow-sm p-5 text-center border">
                <i class="bi bi-megaphone display-4 text-muted d-block mb-3"></i>
                <h5 class="fw-bold text-dark">Belum Ada Pengumuman</h5>
                <p class="text-muted mb-0">Pengumuman resmi untuk {{ $data['name'] }} akan ditampilkan di halaman ini.</p>
            </div>
        @endif
    </div>
</section>
@endsection
