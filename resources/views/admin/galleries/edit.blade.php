@extends('layouts_admin.admin')

@section('title', 'Edit Album Galeri')
@section('page-title', 'Edit Album')

@section('content')

<div class="admin-form-card">

    <div class="admin-form-header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h4><i class="fas fa-images text-warning"></i> Edit Album: {{ $gallery->title }}</h4>
                <p>Perbarui informasi album atau unggah gambar sampul baru.</p>
            </div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.galleries.show', $gallery) }}" class="btn-secondary-custom btn-sm">
                    <i class="fas fa-photo-video"></i> Kelola Foto Album
                </a>
                <a href="{{ route('admin.galleries.index') }}" class="btn-secondary-custom btn-sm">
                    <i class="fas fa-arrow-left"></i> Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>

    @if ($errors->any())
        <div class="mx-4 mt-4 alert alert-danger text-white text-xs" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.galleries.update', $gallery) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('admin.galleries._form')

        <div class="p-3 p-md-4 bg-slate-50 border-t border-slate-200 d-flex align-items-center justify-content-between flex-wrap gap-3">
            <span class="text-xs text-slate-500">
                <i class="fas fa-info-circle text-emerald-600"></i> Pastikan field bertanda <span class="badge-req">* Wajib Diisi</span> telah diisi dengan benar.
            </span>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.galleries.index') }}" class="btn-secondary-custom">
                    <i class="fas fa-times"></i> Batal
                </a>
                <button type="submit" class="btn-brand-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
            </div>
        </div>

    </form>

</div>

@endsection
