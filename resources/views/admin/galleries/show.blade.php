@extends('layouts_admin.admin')

@section('title',$gallery->title)
@section('page-title',$gallery->title)

@section('content')

<div class="card">

    <div class="card-body">

    <h3>
        {{ $gallery->title }}
    </h3>

    <p>
        {{ $gallery->description }}
    </p>

    <hr>

    @if(session('success'))
        <div class="alert alert-success text-white text-xs mb-3" role="alert">
            <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger text-white text-xs mb-3" role="alert">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h5>
        Upload Foto
    </h5>

    <form
        action="{{ route('admin.galleries.photos.store',$gallery) }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        <div class="form-group mb-3">
            <div class="file-dropzone-wrapper py-3">
                <input
                    type="file"
                    name="images[]"
                    accept="image/*"
                    data-preview="album-photos-preview"
                    multiple
                    required>
                <div class="file-dropzone-icon">
                    <i class="fas fa-cloud-upload-alt"></i>
                </div>
                <div class="text-xs font-semibold text-slate-700">
                    Pilih satu atau banyak foto untuk diupload ke album
                </div>
                <div class="text-xxs text-slate-500 mt-1">
                    Format: <strong>JPG, PNG, WEBP, GIF</strong> &bull; Maks. 10MB per foto
                </div>
            </div>
            <div id="album-photos-preview" class="live-preview-box" style="display: none;"></div>
        </div>

        <button
            class="btn btn-success">

            Upload Foto

        </button>

    </form>

    <hr>

    <div class="row">

        @forelse($gallery->photos as $photo)

            <div class="col-md-3">

                <div class="card">

                    <img
                        src="{{ asset('storage/'.$photo->image) }}"
                        class="card-img-top"
                        style="
                            height:200px;
                            object-fit:cover;
                        ">

                    <div class="card-body text-center">

                        <form
                            action="{{ route('admin.gallery-photos.destroy',$photo) }}"
                            method="POST">

                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-sm"
                                onclick="return confirm('Hapus foto?')">

                                Hapus

                            </button>

                        </form>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">

                <div class="alert alert-info">

                    Belum ada foto.

                </div>

            </div>

        @endforelse

    </div>

</div>

</div>

@endsection
