@extends('layouts_admin.admin')

@section('title', 'Manajemen Dokumen Akademik')
@section('page-title', 'Dokumen Akademik')

@section('content')

<div class="admin-form-card">

    <div class="admin-form-header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4><i class="fas fa-link text-warning"></i> Manajemen Dokumen &amp; Tautan Berkas</h4>
                <p>Sematkan link Google Drive / Google Docs, isi judul sub bab untuk memisah tabel, dan tentukan halaman publik tujuannya.</p>
            </div>
            <span class="badge bg-white text-emerald-800 text-xs px-3 py-2 rounded-full font-bold shadow-sm">
                <i class="fab fa-google-drive text-emerald-600 me-1"></i> Cloud Drive &amp; Documents
            </span>
        </div>
    </div>

    <div class="p-3 p-md-4">

        {{-- Notifikasi Sukses --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show text-white text-xs mb-4" role="alert">
                <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
            </div>
        @endif

        {{-- Notifikasi Error Session --}}
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show text-white text-xs mb-4" role="alert">
                <i class="fas fa-exclamation-circle me-1"></i> {{ session('error') }}
            </div>
        @endif

        {{-- Notifikasi Error --}}
        @if($errors->any())
            <div class="alert alert-danger py-2 small mb-4">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row g-4">

            {{-- FORM UPLOAD LINK DOKUMEN --}}
            <div class="col-xl-5">
                <div class="form-section-card h-100">
                    <div class="form-section-header">
                        <div class="form-section-icon">
                            <i class="fab fa-google-drive"></i>
                        </div>
                        <div>
                            <h5 class="form-section-title">Tambah Tautan Dokumen</h5>
                            <p class="form-section-desc">Pilih lokasi tampilan halaman &amp; kategori dokumen.</p>
                        </div>
                    </div>

                    <form action="{{ route('admin.document.store') }}" method="POST">
                        @csrf

                        {{-- TARGET HALAMAN / UNIT --}}
                        <div class="mb-3">
                            <label class="form-label-custom">
                                <span>Tampilkan di Halaman / Unit</span>
                                <span class="badge-req">* Wajib Dipilih</span>
                            </label>
                            <select name="target_scope" class="form-select-custom @error('target_scope') border-rose-500 @enderror" required>
                                @foreach($allowedScopes as $scopeKey => $scopeLabel)
                                    <option value="{{ $scopeKey }}" {{ old('target_scope', array_key_first($allowedScopes)) === $scopeKey ? 'selected' : '' }}>
                                        {{ $scopeLabel }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-hint">
                                <i class="fas fa-sitemap"></i>
                                <span>Menentukan di website Prodi, Fakultas, Unit, atau Halaman Utama mana dokumen ini akan tampil.</span>
                            </div>
                        </div>

                        {{-- MENU / BAGIAN AKADEMIK --}}
                        <div class="mb-3">
                            <label class="form-label-custom">
                                <span>Bagian / Menu Tujuan</span>
                                <span class="badge-opt">Default: Dokumen Akademik</span>
                            </label>
                            <select name="target_section" class="form-select-custom">
                                @foreach($sectionOptions as $secKey => $secLabel)
                                    <option value="{{ $secKey }}" {{ old('target_section', 'dokumen') === $secKey ? 'selected' : '' }}>
                                        {{ $secLabel }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- JUDUL SUB BAB / PEMISAH TABEL --}}
                        <div class="mb-3">
                            <label class="form-label-custom">
                                <span>Judul Sub Bab (Pemisah Tabel)</span>
                                <span class="badge-opt">Opsional</span>
                            </label>
                            <input type="text"
                                   name="category_title"
                                   list="category-suggestions"
                                   class="form-control-custom @error('category_title') border-rose-500 @enderror"
                                   placeholder="Contoh: Data Arsip Akreditasi"
                                   value="{{ old('category_title') }}">
                            <datalist id="category-suggestions">
                                @foreach($existingCategories as $cat)
                                    <option value="{{ $cat }}"></option>
                                @endforeach
                            </datalist>
                            <div class="form-hint">
                                <i class="fas fa-layer-group"></i>
                                <span>Satu judul sub bab = satu tabel. Contoh: Data Arsip Akreditasi (tabel 1), Data Arsip Kelulusan Mahasiswa (tabel 2 di bawahnya). Nomor urut 1, 2, 3 diulang di setiap sub bab.</span>
                            </div>
                        </div>

                        {{-- NAMA DOKUMEN --}}
                        <div class="mb-3">
                            <label class="form-label-custom">
                                <span>Nama / Judul Dokumen</span>
                                <span class="badge-req">* Wajib Diisi</span>
                            </label>
                            <input type="text"
                                   name="name"
                                   class="form-control-custom @error('name') border-rose-500 @enderror"
                                   placeholder="Contoh: Formulir Pengajuan Judul Skripsi"
                                   value="{{ old('name') }}"
                                   required>
                            <div class="form-hint">
                                <i class="fas fa-pen"></i>
                                <span>Gunakan nama yang jelas dan mudah dipahami mahasiswa/dosen.</span>
                            </div>
                        </div>

                        <div class="row g-2 mb-3">
                            {{-- TAHUN TERBIT --}}
                            <div class="col-5">
                                <label class="form-label-custom">
                                    <span>Tahun Terbit</span>
                                    <span class="badge-req">* Wajib</span>
                                </label>
                                <input type="number"
                                       name="year"
                                       class="form-control-custom @error('year') border-rose-500 @enderror"
                                       value="{{ old('year', date('Y')) }}"
                                       min="2000"
                                       max="{{ date('Y') + 1 }}"
                                       required>
                            </div>

                            {{-- FORMAT / TIPE DOKUMEN --}}
                            <div class="col-7">
                                <label class="form-label-custom">
                                    <span>Format File</span>
                                    <span class="badge-opt">Auto-deteksi</span>
                                </label>
                                <select name="file_extension" class="form-select-custom">
                                    <option value="" {{ old('file_extension') == '' ? 'selected' : '' }}>Auto-Deteksi dari Link</option>
                                    <option value="gdrive" {{ old('file_extension') == 'gdrive' ? 'selected' : '' }}>Google Docs / Drive</option>
                                    <option value="pdf" {{ old('file_extension') == 'pdf' ? 'selected' : '' }}>PDF Document (.pdf)</option>
                                    <option value="docx" {{ old('file_extension') == 'docx' ? 'selected' : '' }}>Microsoft Word (.docx)</option>
                                    <option value="xlsx" {{ old('file_extension') == 'xlsx' ? 'selected' : '' }}>Microsoft Excel (.xlsx)</option>
                                    <option value="pptx" {{ old('file_extension') == 'pptx' ? 'selected' : '' }}>PowerPoint (.pptx)</option>
                                    <option value="link" {{ old('file_extension') == 'link' ? 'selected' : '' }}>Tautan Lainnya</option>
                                </select>
                            </div>
                        </div>

                        {{-- LINK DOKUMEN (GOOGLE DRIVE / CLOUD URL) --}}
                        <div class="mb-4">
                            <label class="form-label-custom">
                                <span>Link Tautan Dokumen (Google Drive / Cloud)</span>
                                <span class="badge-req">* Wajib Diisi</span>
                            </label>
                            <div class="position-relative">
                                <input type="url"
                                       name="file_path"
                                       class="form-control-custom @error('file_path') border-rose-500 @enderror ps-5"
                                       placeholder="https://docs.google.com/document/d/... atau https://drive.google.com/..."
                                       value="{{ old('file_path') }}"
                                       required>
                                <div class="position-absolute top-50 start-0 translate-middle-y ps-3 text-emerald-600">
                                    <i class="fas fa-link"></i>
                                </div>
                            </div>

                            {{-- PANDUAN PENGGUNAAN --}}
                            <div class="mt-2.5 p-2.5 bg-emerald-50 border border-emerald-200 rounded-lg text-xxs text-emerald-900">
                                <div class="font-bold mb-1 d-flex align-items-center gap-1">
                                    <i class="fas fa-lightbulb text-amber-500"></i> Cara Membagikan Link Google Drive:
                                </div>
                                <ol class="mb-0 ps-3">
                                    <li>Buka dokumen di <strong>Google Drive / Docs</strong>.</li>
                                    <li>Klik tombol <strong>Bagikan (Share)</strong> di pojok kanan atas.</li>
                                    <li>Ubah akses umum menjadi: <strong>"Siapa saja yang memiliki link"</strong> (Viewer).</li>
                                    <li>Klik <strong>Salin Link</strong> lalu tempelkan (paste) di kolom ini.</li>
                                </ol>
                            </div>
                        </div>

                        <button type="submit" class="btn-brand-primary w-100 justify-content-center py-2.5 shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Tautan Dokumen
                        </button>
                    </form>
                </div>
            </div>

            {{-- LIST DOKUMEN TERDAFTAR --}}
            <div class="col-xl-7">
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm h-100">
                    <div class="p-3 bg-slate-50 border-b border-slate-200 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span class="font-bold text-xs text-slate-800 d-flex align-items-center gap-2">
                            <i class="fas fa-folder-open text-emerald-600"></i> Dokumen &amp; Tautan Terdaftar
                        </span>
                        <span class="badge bg-emerald-100 text-emerald-800 text-xxs font-bold">{{ $documents->total() }} Dokumen</span>
                    </div>

                    {{-- Filter bar --}}
                    <div class="p-3 pb-0">
                        <form action="{{ route('admin.document.index') }}" method="GET" class="row g-2 align-items-center">
                            <div class="col-md-5">
                                <input type="text" name="search" value="{{ request('search') }}" class="form-control-custom py-1.5 text-xs" placeholder="Cari nama dokumen / kategori...">
                            </div>
                            <div class="col-md-5">
                                <select name="scope" class="form-select-custom py-1.5 text-xs" onchange="this.form.submit()">
                                    <option value="">
                                        {{ count($allowedScopes) === 1 ? '-- Semua: ' . reset($allowedScopes) . ' --' : '-- Semua Halaman Tujuan --' }}
                                    </option>
                                    @foreach($allowedScopes as $sKey => $sLabel)
                                        <option value="{{ $sKey }}" {{ request('scope') === $sKey ? 'selected' : '' }}>{{ $sLabel }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2 d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-dark w-100 mb-0 text-xs">Filter</button>
                            </div>
                        </form>
                    </div>

                    <div class="p-3">
                        <div class="table-responsive">
                            <table class="table mb-0 align-middle table-hover">
                                <thead class="bg-slate-50 text-xxs text-slate-500 uppercase">
                                    <tr>
                                        <th class="ps-2">Dokumen &amp; Kategori</th>
                                        <th>Target Halaman</th>
                                        <th class="text-center" style="width: 65px;">Tahun</th>
                                        <th class="text-center" style="width: 85px;">Format</th>
                                        <th class="text-center" style="width: 115px; white-space: nowrap;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($documents as $doc)
                                    @php
                                        $ext = strtolower($doc->file_extension ?? 'gdrive');
                                        $badgeBg = 'bg-slate-100 text-slate-700';
                                        if (in_array($ext, ['gdrive', 'docs'])) {
                                            $badgeBg = 'bg-blue-100 text-blue-800 border border-blue-200';
                                        } elseif ($ext === 'pdf') {
                                            $badgeBg = 'bg-rose-100 text-rose-800 border border-rose-200';
                                        } elseif (in_array($ext, ['docx', 'doc'])) {
                                            $badgeBg = 'bg-sky-100 text-sky-800 border border-sky-200';
                                        } elseif (in_array($ext, ['xlsx', 'xls'])) {
                                            $badgeBg = 'bg-emerald-100 text-emerald-800 border border-emerald-200';
                                        }
                                        $targetUrl = Str::startsWith($doc->file_path, ['http://', 'https://']) ? $doc->file_path : asset('storage/' . $doc->file_path);
                                    @endphp
                                    <tr>
                                        <td class="ps-2">
                                            <div class="font-bold text-slate-800 text-xs mb-1">{{ $doc->name }}</div>
                                            <div class="d-flex flex-wrap gap-1 align-items-center">
                                                @if(!empty($doc->category_title))
                                                    <span class="badge bg-amber-50 text-amber-800 border border-amber-200 text-xxs">
                                                        <i class="fas fa-tag me-1"></i>{{ $doc->category_title }}
                                                    </span>
                                                @endif
                                                @if(Str::startsWith($doc->file_path, ['http://', 'https://']))
                                                    <span class="badge bg-emerald-50 text-emerald-700 text-xxs border border-emerald-200">
                                                        <i class="fab fa-google-drive me-1"></i> Cloud
                                                    </span>
                                                @endif
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-slate-100 text-slate-700 border text-xxs d-inline-block mb-1 text-start" style="white-space: normal; line-height: 1.3;">
                                                {{ $doc->target_scope_label }}
                                            </span>
                                            <div class="text-xxs text-slate-500">
                                                Menu: {{ $doc->target_section_label }}
                                            </div>
                                        </td>
                                        <td class="text-center font-bold text-slate-700 text-xs">{{ $doc->year }}</td>
                                        <td class="text-center">
                                            <span class="badge {{ $badgeBg }} text-xxs font-bold uppercase px-2 py-1 rounded">
                                                {{ $doc->format_label ?? strtoupper($doc->file_extension ?? 'LINK') }}
                                            </span>
                                        </td>
                                        <td class="text-center" style="white-space: nowrap;">
                                            <div class="d-inline-flex align-items-center justify-content-center gap-1">
                                                <a href="{{ $targetUrl }}" target="_blank" rel="noopener noreferrer" class="btn btn-sm btn-outline-info p-1 px-2 mb-0" title="Buka Dokumen di Tab Baru">
                                                    <i class="fas fa-external-link-alt"></i>
                                                </a>
                                                <button type="button"
                                                        class="btn btn-sm btn-outline-warning p-1 px-2 mb-0"
                                                        title="Edit Dokumen"
                                                        onclick="openEditDocumentModal({{ json_encode([
                                                            'id' => $doc->id,
                                                            'name' => $doc->name,
                                                            'category_title' => $doc->category_title ?? '',
                                                            'year' => $doc->year,
                                                            'file_extension' => $doc->file_extension ?? 'gdrive',
                                                            'file_path' => $doc->file_path,
                                                            'target_scope' => $doc->target_scope ?? 'global',
                                                            'target_section' => $doc->target_section ?? 'dokumen',
                                                            'update_url' => route('admin.document.update', $doc->id),
                                                        ]) }})">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <form action="{{ route('admin.document.destroy', $doc->id) }}" method="POST" class="d-inline m-0" onsubmit="return confirm('Hapus dokumen ini?')">
                                                    @csrf @method('DELETE')
                                                    <button type="submit" class="btn btn-sm btn-outline-danger p-1 px-2 mb-0" title="Hapus Dokumen"><i class="fas fa-trash-alt"></i></button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-slate-400 py-4 text-xs">
                                            <i class="fas fa-folder-open fa-2x d-block mb-2 text-slate-300"></i>
                                            Belum ada dokumen yang ditambahkan.
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        {{-- Pagination --}}
                        @if($documents->hasPages())
                            <div class="mt-3 pt-3 border-t border-slate-200 d-flex justify-content-end">
                                {{ $documents->links() }}
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>

    </div>

</div>

{{-- MODAL EDIT DOKUMEN --}}
<div class="modal fade" id="editDocumentModal" tabindex="-1" aria-labelledby="editDocumentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header text-white" style="background: linear-gradient(135deg, #0b5345 0%, #134e4a 100%);">
                <h6 class="modal-title text-white font-bold mb-0" id="editDocumentModalLabel">
                    <i class="fas fa-edit me-1 text-warning"></i> Edit Tautan &amp; Penempatan Dokumen
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editDocumentForm" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label-custom"><span>Tampilkan di Halaman / Unit</span></label>
                        <select name="target_scope" id="edit_doc_scope" class="form-select-custom" required>
                            @foreach($allowedScopes as $scopeKey => $scopeLabel)
                                <option value="{{ $scopeKey }}">{{ $scopeLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom"><span>Bagian / Menu Tujuan</span></label>
                        <select name="target_section" id="edit_doc_section" class="form-select-custom">
                            @foreach($sectionOptions as $secKey => $secLabel)
                                <option value="{{ $secKey }}">{{ $secLabel }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom"><span>Judul Sub Bab (Pemisah Tabel)</span></label>
                        <input type="text" name="category_title" id="edit_doc_category" list="category-suggestions" class="form-control-custom" placeholder="Contoh: Data Arsip Akreditasi">
                    </div>
                    <div class="mb-3">
                        <label class="form-label-custom"><span>Nama / Judul Dokumen</span></label>
                        <input type="text" name="name" id="edit_doc_name" class="form-control-custom" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-5">
                            <label class="form-label-custom"><span>Tahun</span></label>
                            <input type="number" name="year" id="edit_doc_year" class="form-control-custom" min="2000" max="{{ date('Y') + 1 }}" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label-custom"><span>Format File</span></label>
                            <select name="file_extension" id="edit_doc_ext" class="form-select-custom">
                                <option value="gdrive">Google Docs / Drive</option>
                                <option value="pdf">PDF Document (.pdf)</option>
                                <option value="docx">Microsoft Word (.docx)</option>
                                <option value="xlsx">Microsoft Excel (.xlsx)</option>
                                <option value="pptx">PowerPoint (.pptx)</option>
                                <option value="link">Tautan Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-0">
                        <label class="form-label-custom"><span>Link Tautan Dokumen</span></label>
                        <input type="url" name="file_path" id="edit_doc_path" class="form-control-custom" required>
                    </div>
                </div>
                <div class="modal-footer bg-slate-50 border-top">
                    <button type="button" class="btn-secondary-custom btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-brand-primary btn-sm"><i class="fas fa-save me-1"></i> Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('js')
<script>
function openEditDocumentModal(doc) {
    const form = document.getElementById('editDocumentForm');
    form.action = doc.update_url;
    document.getElementById('edit_doc_name').value = doc.name || '';
    document.getElementById('edit_doc_category').value = doc.category_title || '';
    document.getElementById('edit_doc_year').value = doc.year || '';
    document.getElementById('edit_doc_path').value = doc.file_path || '';

    const scopeSel = document.getElementById('edit_doc_scope');
    if (scopeSel) {
        const targetScope = doc.target_scope || '';
        const hasOption = Array.from(scopeSel.options).some(opt => opt.value === targetScope);
        scopeSel.value = hasOption ? targetScope : (scopeSel.options[0]?.value || '');
    }

    const secSel = document.getElementById('edit_doc_section');
    if (secSel) secSel.value = doc.target_section || 'dokumen';

    const extSel = document.getElementById('edit_doc_ext');
    if (extSel) extSel.value = doc.file_extension || 'gdrive';

    const modalEl = document.getElementById('editDocumentModal');
    if (modalEl && typeof bootstrap !== 'undefined') {
        bootstrap.Modal.getOrCreateInstance(modalEl).show();
    }
}
</script>
@endpush
