@extends('layouts_admin.admin')

@section('title','Detail Berita')
@section('page-title','Detail Berita')

@section('content')

<div class="card">
    <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h3 class="mb-1">{{ $news->title }}</h3>
            <small class="text-muted">
                <i class="far fa-calendar-alt me-1"></i> {{ ($news->display_date ?? $news->created_at)?->format('d F Y') }}
            </small>
        </div>

        <a href="{{ route('admin.news.index') }}" class="btn btn-secondary btn-sm">
            Kembali
        </a>
    </div>

    <div class="card-body">

        <img src="{{ $news->display_thumbnail_url }}"
             alt="{{ $news->title }}"
             class="img-fluid rounded-3 mb-4 shadow-sm border border-slate-200"
             style="max-height: 400px; width: 100%; object-fit: cover;"
             onerror="this.onerror=null;this.src='{{ asset(\App\Models\News::PLACEHOLDER_IMAGE) }}';">

        <div class="content">
            {!! $news->content !!}
        </div>

    </div>
</div>

@endsection
