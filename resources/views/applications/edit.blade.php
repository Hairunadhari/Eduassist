@extends('layouts.main')

@section('title', 'Perbaiki Pengajuan')

@section('content')

<div class="alert alert-warning">

    <h6 class="fw-bold">
        <i class="bi bi-exclamation-triangle me-1"></i>
        Catatan dari Operator
    </h6>

    <p class="mb-0">
        {{ $application->revision_note }}
    </p>

</div>

<div class="card p-4">

    <h5 class="fw-bold">Perbaikan Data Pengajuan</h5>

    <p class="text-muted mb-4">
        Silakan perbaiki data sesuai catatan operator.
    </p>

    <form action="{{ route('applications.update', $application) }}"
          method="POST"
          enctype="multipart/form-data">

        @csrf
        @method('PUT')

        @include('applications._form')

        <hr class="my-4">

        <div class="d-flex justify-content-end gap-2">

            <a href="{{ route('applications.show', $application) }}"
               class="btn btn-light border">
                Batal
            </a>

            <button class="btn btn-primary">
                <i class="bi bi-send me-1"></i>
                Kirim Ulang Pengajuan
            </button>

        </div>

    </form>

</div>

@endsection