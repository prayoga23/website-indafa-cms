@extends('frontend.layouts.app')

@section('title', 'Pimpinan - ' . $data['name'])

@section('content')
<style>
    :root {
        --pro-color: {{ $data['color'] }};
    }

    .leader-card-img-full {
        width: 100%;
        aspect-ratio: 3 / 4;
        background-color: #f8fafc;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .leader-card-img-full img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center bottom;
    }
</style>

<section class="page-hero prodi-page-hero">
    <div class="container text-center text-white">
        <h5 class="text-gold text-uppercase fw-semibold tracking-wider">Profil</h5>
        <h1 class="display-4 fw-bold text-uppercase">Pimpinan Program Studi</h1>
    </div>
</section>

<section class="py-5 bg-premium-light">
    <div class="container py-3">

        @php
            $headPhoto = !empty($data['head_photo'])
                ? (\Illuminate\Support\Str::startsWith($data['head_photo'], ['http://', 'https://']) ? $data['head_photo'] : asset('storage/' . $data['head_photo']))
                : asset('assets/img/ketua-lpm.png');

            $secPhoto = !empty($data['secretary_photo'])
                ? (\Illuminate\Support\Str::startsWith($data['secretary_photo'], ['http://', 'https://']) ? $data['secretary_photo'] : asset('storage/' . $data['secretary_photo']))
                : asset('assets/img/ketua-lpm.png');
        @endphp

        <div class="row g-4 justify-content-center">
            <!-- Kaprodi -->
            <div class="col-sm-6 col-md-5 col-lg-4">
                <div class="leader-card p-3 h-100" style="border-top: 3px solid var(--pro-color)">
                    <div class="leader-card-img-full rounded-3">
                        <img src="{{ $headPhoto }}" alt="{{ $data['head'] }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/profile-placeholder.svg') }}'">
                    </div>
                    <div class="leader-card-body text-center mt-3">
                        <h5 class="fw-bold mb-1" style="color:var(--pro-color)">{{ $data['head'] }}</h5>
                        <p class="text-muted small mb-0">{{ $data['head_title'] ?? 'Ketua Program Studi' }}</p>
                    </div>
                </div>
            </div>

            <!-- Sekprodi -->
            <div class="col-sm-6 col-md-5 col-lg-4">
                <div class="leader-card p-3 h-100" style="border-top: 3px solid var(--pro-color)">
                    <div class="leader-card-img-full rounded-3">
                        <img src="{{ $secPhoto }}" alt="{{ $data['secretary_name'] ?? 'Sekretaris Program Studi' }}" onerror="this.onerror=null;this.src='{{ asset('assets/img/profile-placeholder.svg') }}'">
                    </div>
                    <div class="leader-card-body text-center mt-3">
                        <h5 class="fw-bold mb-1" style="color:var(--pro-color)">{{ $data['secretary_name'] ?? 'Ustadz Rahmat Hidayat, M.A.' }}</h5>
                        <p class="text-muted small mb-0">Sekretaris Program Studi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
