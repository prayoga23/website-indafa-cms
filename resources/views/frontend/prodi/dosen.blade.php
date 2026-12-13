@extends('frontend.layouts.app')

@section('title', 'Profil Dosen - ' . $data['name'])

@section('content')
<style>
    :root {
        --pro-color: {{ $data['color'] }};
    }

    .dosen-prodi-card {
        background: #ffffff;
        border-radius: 16px;
        overflow: hidden;
        border: 1px solid rgba(11, 83, 69, 0.08);
        transition: transform 0.35s cubic-bezier(0.165, 0.84, 0.44, 1), box-shadow 0.35s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .dosen-prodi-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 35px rgba(11, 83, 69, 0.12) !important;
        border-color: var(--pro-color);
    }

    .dosen-img-wrapper {
        position: relative;
        width: 100%;
        height: 260px;
        overflow: hidden;
        background-color: #f0f0f0;
    }

    .dosen-img-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: top center;
        transition: transform 0.5s ease;
    }

    .dosen-prodi-card:hover .dosen-img-wrapper img {
        transform: scale(1.06);
    }

    .dosen-badge-position {
        position: absolute;
        bottom: 12px;
        left: 12px;
        background-color: var(--pro-color);
        color: #cca43b;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 4px 12px;
        border-radius: 20px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border: 1px solid rgba(204, 164, 59, 0.35);
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
    }

    .dosen-info-body {
        padding: 20px 15px;
        text-align: center;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }

    .dosen-name {
        font-size: 1.05rem;
        font-weight: 700;
        color: #1a1a1a;
        line-height: 1.3;
        margin-bottom: 6px;
        min-height: 42px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .dosen-specialization {
        display: inline-block;
        font-size: 0.8rem;
        color: var(--pro-color);
        font-weight: 600;
        background-color: rgba(11, 83, 69, 0.06);
        padding: 2px 10px;
        border-radius: 4px;
        margin: 0 auto 4px auto;
    }

    .dosen-nidn {
        font-size: 0.78rem;
        color: #64748b;
        letter-spacing: 0.5px;
        margin-bottom: 0;
    }
</style>

<section class="page-hero" style="background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.85)), url('{{ asset('assets/img/background website indafa.png') }}') no-repeat center center; background-size: cover;">
    <div class="container text-center text-white mt-5">
        <h5 class="text-gold text-uppercase fw-semibold tracking-wider">Profil</h5>
        <h1 class="display-4 fw-bold text-uppercase">Dosen {{ $data['name'] }}</h1>
    </div>
</section>

<section class="py-5 bg-premium-light">
    <div class="container py-4">
        @if(isset($lecturers) && $lecturers->count() > 0)
            <div class="row g-4 justify-content-center">
                @foreach($lecturers as $lecturer)
                <div class="col-sm-6 col-md-6 col-lg-4 col-xl-3">
                    <div class="dosen-prodi-card shadow-sm">
                        <div class="dosen-img-wrapper">
                            <img src="{{ $lecturer->photo ? asset('storage/' . $lecturer->photo) : asset('assets/img/ketua-lpm.png') }}"
                                 alt="{{ $lecturer->name }}"
                                 onerror="this.onerror=null;this.src='{{ asset('assets/img/profile-placeholder.svg') }}';">
                            <div class="dosen-badge-position">{{ $lecturer->position ?: 'Dosen Tetap' }}</div>
                        </div>

                        <div class="dosen-info-body">
                            <h5 class="dosen-name">{{ $lecturer->name }}</h5>
                            <span class="dosen-specialization">{{ $lecturer->education ?? 'Dosen Tetap' }}</span>
                            <p class="small text-muted mb-1">{{ $lecturer->studyProgram->name ?? $data['name'] }}</p>
                            @if($lecturer->nidn)
                                <p class="dosen-nidn text-muted mb-3">NUPTK / NIDN. {{ $lecturer->nidn }}</p>
                            @else
                                <p class="dosen-nidn text-muted mb-3">NUPTK / NIDN. -</p>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @else
            <div class="row justify-content-center py-5">
                <div class="col-md-8 col-lg-6 text-center">
                    <div class="card border-0 shadow-sm rounded-4 p-5" style="background: #ffffff;">
                        <div class="mb-3">
                            <i class="bi bi-person-badge text-muted" style="font-size: 3.5rem; color: var(--pro-color) !important;"></i>
                        </div>
                        <h4 class="fw-bold mb-2 text-dark">Profil Dosen Belum Tersedia</h4>
                        <p class="text-secondary mb-0">
                            Data dewan pengajar untuk <strong>{{ $data['name'] }}</strong> sedang dalam tahap pembaruan data oleh pihak akademis.
                        </p>
                    </div>
                </div>
            </div>
        @endif
    </div>
</section>
@endsection
