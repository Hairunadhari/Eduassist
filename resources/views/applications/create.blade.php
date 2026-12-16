@extends('layouts.main')

@section('title', 'Buat Pengajuan Bantuan')

@section('content')

<div class="card p-4">

    <h5 class="fw-bold">
        Informasi Ekonomi Keluarga
    </h5>

    <p class="text-muted mb-4">
        Lengkapi informasi berikut dengan data yang benar.
    </p>

    <form action="{{ route('applications.store') }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf

        @include('applications._form')

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('applications.index') }}"
               class="btn btn-light border">
                Batal
            </a>

            <button class="btn btn-primary">
                <i class="bi bi-send me-1"></i>
                Kirim Pengajuan
            </button>

        </div>

    </form>

</div>

@endsection