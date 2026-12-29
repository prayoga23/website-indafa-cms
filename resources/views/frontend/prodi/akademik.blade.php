@extends('frontend.layouts.app')

@section('title', $title . ' - ' . $data['name'])

@section('content')
<style>
    :root {
        --pro-color: {{ $data['color'] }};
    }
</style>

<section class="page-hero prodi-page-hero">
    <div class="container text-center text-white">
        <h5 class="text-gold text-uppercase fw-semibold tracking-wider">Akademik</h5>
        <h1 class="display-4 fw-bold text-uppercase">{{ $title }}</h1>
    </div>
</section>

<section class="py-5 bg-premium-light">
    <div class="container py-3">

        {{-- 1. DOKUMEN --}}
        @if($page === 'dokumen')
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    @include('frontend.components.grouped_documents', [
                        'groupedDocuments' => $groupedDocuments ?? collect(),
                        'accentColor' => $data['color'],
                        'emptyMessage' => 'Belum ada dokumen akademik yang ditautkan untuk ' . $data['name'] . '.',
                    ])
                </div>
            </div>

        {{-- 2. FORM PERSURATAN --}}
        @elseif($page === 'persuratan')
            @if(isset($documents) && $documents->count() > 0)
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        @include('frontend.components.grouped_documents', [
                            'groupedDocuments' => $groupedDocuments,
                            'accentColor' => $data['color'],
                        ])
                    </div>
                </div>
            @else
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead>
                                    <tr style="border-bottom: 2px solid #e9ecef; background-color: #ffffff;">
                                        <th scope="col" class="py-3 px-4 fw-bold text-dark" style="width: 80px;">No</th>
                                        <th scope="col" class="py-3 fw-bold text-dark">Nama</th>
                                        <th scope="col" class="py-3 px-4 text-end fw-bold text-dark" style="width: 160px; padding-right: 2.5rem !important;">keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td class="px-4 py-3 fw-normal text-secondary">1</td>
                                        <td class="py-3 text-dark fw-medium">Form Pengajuan Surat Keterangan Aktif Kuliah</td>
                                        <td class="text-end py-3 px-4" style="padding-right: 2.5rem !important;">
                                            <a href="#" class="fw-bold text-decoration-underline" style="color: #c59b27;">Download</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 fw-normal text-secondary">2</td>
                                        <td class="py-3 text-dark fw-medium">Form Pengajuan Surat Izin Penelitian / Observasi</td>
                                        <td class="text-end py-3 px-4" style="padding-right: 2.5rem !important;">
                                            <a href="#" class="fw-bold text-decoration-underline" style="color: #c59b27;">Download</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 fw-normal text-secondary">3</td>
                                        <td class="py-3 text-dark fw-medium">Form Surat Bebas Tanggungan Perpustakaan & Laboratorium</td>
                                        <td class="text-end py-3 px-4" style="padding-right: 2.5rem !important;">
                                            <a href="#" class="fw-bold text-decoration-underline" style="color: #c59b27;">Download</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 fw-normal text-secondary">4</td>
                                        <td class="py-3 text-dark fw-medium">Form Permohonan Cek Plagiasi / Similarity Turnitin</td>
                                        <td class="text-end py-3 px-4" style="padding-right: 2.5rem !important;">
                                            <a href="#" class="fw-bold text-decoration-underline" style="color: #c59b27;">Download</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 fw-normal text-secondary">5</td>
                                        <td class="py-3 text-dark fw-medium">Form Pengajuan Judul & Dosen Pembimbing Skripsi</td>
                                        <td class="text-end py-3 px-4" style="padding-right: 2.5rem !important;">
                                            <a href="#" class="fw-bold text-decoration-underline" style="color: #c59b27;">Download</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 fw-normal text-secondary">6</td>
                                        <td class="py-3 text-dark fw-medium">Form Permohonan Ujian Munaqasyah Skripsi</td>
                                        <td class="text-end py-3 px-4" style="padding-right: 2.5rem !important;">
                                            <a href="#" class="fw-bold text-decoration-underline" style="color: #c59b27;">Download</a>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td class="px-4 py-3 fw-normal text-secondary">7</td>
                                        <td class="py-3 text-dark fw-medium">Formulir Pendaftaran Wisuda & Bebas Tanggungan Akademik</td>
                                        <td class="text-end py-3 px-4" style="padding-right: 2.5rem !important;">
                                            <a href="#" class="fw-bold text-decoration-underline" style="color: #c59b27;">Download</a>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            @endif

        {{-- 3. TURNITIN --}}
        @elseif($page === 'turnitin')
            <div class="text-center mb-5">
                <span class="page-section-eyebrow">Anti Plagiarisme</span>
                <h2 class="page-section-title text-uppercase" style="color:var(--pro-color)">Cek Plagiasi Turnitin</h2>
                <div class="page-section-divider mx-auto mt-2" style="background-color: var(--pro-color)"></div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="info-card p-5 border-0 shadow-sm" style="border-top:4px solid var(--pro-color) !important;">
                        <h4 class="fw-bold mb-3 text-center text-dark-green">Formulir Cek Similarity Turnitin</h4>
                        <p class="text-center text-muted small mb-4">Unggah draf karya tulis ilmiah atau bab skripsi Anda untuk dicek tingkat kesamaannya sebelum sidang.</p>
                        <form onsubmit="event.preventDefault(); document.getElementById('turnitin-info-prodi').classList.remove('d-none');">
                            <div id="turnitin-info-prodi" class="alert alert-info small d-none mb-3">
                                Permintaan cek similarity Turnitin diteruskan melalui layanan akademik prodi. Silakan kirimkan dokumen Anda melalui <a href="{{ route('frontend.prodi.kontak', $data['id']) }}" class="fw-bold text-decoration-underline">Halaman Kontak Prodi</a>.
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-secondary">NIM Mahasiswa</label>
                                <input type="text" class="form-control" placeholder="Masukkan NIM" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-secondary">Nama Lengkap</label>
                                <input type="text" class="form-control" placeholder="Masukkan Nama Lengkap" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-secondary">File Karya Ilmiah (.doc / .docx / .pdf)</label>
                                <input type="file" class="form-control" required>
                            </div>
                            <button type="submit" class="btn text-white w-100 py-2 fw-semibold" style="background:var(--pro-color); border-radius:50px;">Unggah File</button>
                        </form>
                    </div>
                </div>
            </div>

        {{-- 5. KALENDER --}}
        @elseif($page === 'kalender')
            @if(isset($documents) && $documents->count() > 0)
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        @include('frontend.components.grouped_documents', [
                            'groupedDocuments' => $groupedDocuments,
                            'accentColor' => $data['color'],
                        ])
                    </div>
                </div>
            @endif
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    {{-- Agenda Kegiatan Utama --}}
                    <div class="info-card p-4 p-md-5 border-0 shadow-sm bg-white rounded-4 mb-4">
                        <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center pb-3 mb-4 border-bottom gap-3">
                            <div>
                                <h4 class="fw-bold mb-1" style="color: var(--pro-color);">
                                    <i class="bi bi-calendar3 me-2"></i>Agenda Kegiatan Semester Ganjil 2026/2027
                                </h4>
                                <p class="text-muted small mb-0">Tahun Akademik 2026/2027 Program Studi {{ $data['name'] }}</p>
                            </div>
                            <a href="{{ route('frontend.prodi.akademik', [$data['id'], 'kalender']) }}" class="btn btn-sm text-white px-4 py-2 flex-shrink-0" style="background-color: var(--pro-color); border-radius: 50px;">
                                <i class="bi bi-calendar3 me-1"></i> Lihat Dokumen
                            </a>
                        </div>
                    </div>

                    {{-- Layanan Persuratan Tambahan --}}
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-card p-4 border-0 shadow-sm text-center bg-white rounded-4 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="icon-circle mx-auto mb-3" style="background:rgba(0,0,0,0.05); color:var(--pro-color); width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-file-earmark-text fs-3"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark-green mb-2">Surat Keterangan Aktif Kuliah</h5>
                                    <p class="small text-muted mb-4">Pengajuan surat keterangan aktif berkuliah untuk keperluan beasiswa, BPJS, dll.</p>
                                </div>
                                <a href="{{ route('frontend.prodi.kontak', $data['id']) }}" class="btn text-white w-100 py-2 fw-semibold" style="background:var(--pro-color); border-radius:50px;">Ajukan Sekarang</a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-card p-4 border-0 shadow-sm text-center bg-white rounded-4 h-100 d-flex flex-column justify-content-between">
                                <div>
                                    <div class="icon-circle mx-auto mb-3" style="background:rgba(0,0,0,0.05); color:var(--pro-color); width: 56px; height: 56px; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                        <i class="bi bi-file-earmark-medical fs-3"></i>
                                    </div>
                                    <h5 class="fw-bold text-dark-green mb-2">Surat Izin Penelitian</h5>
                                    <p class="small text-muted mb-4">Form pengajuan surat izin untuk melakukan penelitian skripsi di instansi/lembaga.</p>
                                </div>
                                <a href="{{ route('frontend.prodi.kontak', $data['id']) }}" class="btn text-white w-100 py-2 fw-semibold" style="background:var(--pro-color); border-radius:50px;">Ajukan Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        {{-- 6. JADWAL --}}
        @elseif($page === 'jadwal')
            @if(isset($documents) && $documents->count() > 0)
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        @include('frontend.components.grouped_documents', [
                            'groupedDocuments' => $groupedDocuments,
                            'accentColor' => $data['color'],
                        ])
                    </div>
                </div>
            @else
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-dark" style="background: var(--pro-color) !important;">
                                <tr>
                                    <th scope="col" class="py-3 px-4">Judul / Deskripsi Jadwal</th>
                                    <th scope="col" class="py-3">Format</th>
                                    <th scope="col" class="py-3 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="py-3 px-4 fw-semibold text-dark-green">
                                        <i class="bi bi-file-earmark-pdf text-danger me-2 fs-5"></i>Jadwal Kuliah Semester Ganjil Tahun Ajaran 2026
                                    </td>
                                    <td><span class="badge bg-danger">PDF</span></td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-sm text-white px-3" style="background:var(--pro-color); border-radius:50px;">
                                            <i class="bi bi-download me-1"></i> Download
                                        </a>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3 px-4 fw-semibold text-dark-green">
                                        <i class="bi bi-file-earmark-pdf text-danger me-2 fs-5"></i>Jadwal Kuliah Semester Genap Tahun Ajaran 2026
                                    </td>
                                    <td><span class="badge bg-danger">PDF</span></td>
                                    <td class="text-center">
                                        <a href="#" class="btn btn-sm text-white px-3" style="background:var(--pro-color); border-radius:50px;">
                                            <i class="bi bi-download me-1"></i> Download
                                        </a>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            @endif

        {{-- 7. KELULUSAN --}}
        @elseif($page === 'kelulusan')
            @if(isset($documents) && $documents->count() > 0)
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        @include('frontend.components.grouped_documents', [
                            'groupedDocuments' => $groupedDocuments,
                            'accentColor' => $data['color'],
                        ])
                    </div>
                </div>
            @endif
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="d-flex flex-column gap-4">
                        @foreach(($data['graduation_steps'] ?? []) as $step)
                            <div class="step-card bg-white p-4 rounded-4 shadow-sm d-flex align-items-start gap-3">
                                <div class="step-number text-white flex-shrink-0" style="background-color: var(--pro-color); width: 45px; height: 45px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 1.25rem;">{{ $loop->iteration }}</div>
                                <div class="step-content">
                                    <h5 class="fw-bold mb-1" style="color: var(--pro-color);">{{ $loop->iteration }}. {{ $step['title'] }}</h5>
                                    @if(!empty($step['desc']))
                                        <p class="text-secondary mb-0">{{ $step['desc'] }}</p>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        {{-- 8. AKREDITASI --}}
        @elseif($page === 'akreditasi')
            @if(isset($documents) && $documents->count() > 0)
                <div class="row justify-content-center mb-4">
                    <div class="col-lg-10">
                        @include('frontend.components.grouped_documents', [
                            'groupedDocuments' => $groupedDocuments,
                            'accentColor' => $data['color'],
                        ])
                    </div>
                </div>
            @endif
            <div class="row justify-content-center">
                <div class="col-lg-{{ !empty($data['certificate_image']) ? '8' : '6' }}">
                    <div class="card fac-card p-4 p-md-5 text-center border-0 shadow-sm" style="border-top: 4px solid var(--pro-color) !important;">
                        <div class="icon-circle mx-auto mb-3" style="background:rgba(0,0,0,0.05); color:var(--pro-color)"><i class="bi bi-patch-check-fill fs-3"></i></div>
                        <h4 class="fw-bold mb-2">{{ $data['name'] }}</h4>
                        <p class="text-muted mb-3">Terakreditasi BAN-PT</p>
                        <span class="badge bg-gold px-4 py-2 text-uppercase fw-bold rounded-pill mb-4" style="font-size:1.05rem; background-color:#cca43b !important;">{{ $data['accreditation'] ?? 'Baik' }}</span>

                        @if(!empty($data['certificate_image']))
                            <div class="mb-4">
                                <a href="{{ $data['certificate_url'] ?? $data['certificate_image'] }}" target="_blank" rel="noopener noreferrer" class="d-block rounded-3 overflow-hidden border shadow-sm">
                                    <img src="{{ $data['certificate_image'] }}"
                                         alt="Sertifikat Akreditasi {{ $data['name'] }}"
                                         class="img-fluid w-100"
                                         loading="eager">
                                </a>
                            </div>
                        @endif

                        <div class="d-flex justify-content-center flex-wrap gap-2">
                            @if(!empty($data['certificate_url']))
                                <a href="{{ $data['certificate_url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="btn text-white px-4 py-2 fw-semibold"
                                   style="background-color:#ea580c; border-radius:50px;">
                                    <i class="bi bi-file-earmark-pdf me-1"></i> Buka Sertifikat (Google Drive)
                                </a>
                            @endif
                            <a href="{{ route('frontend.prodi.akademik', [$data['id'], 'dokumen']) }}" class="btn btn-fac text-white px-4 py-2" style="background:var(--pro-color); border-radius:50px;"><i class="bi bi-folder2-open me-1"></i> Lihat Dokumen Akreditasi</a>
                        </div>
                    </div>
                </div>
            </div>
        @endif

    </div>
</section>
@endsection
