@extends('layouts.main')

@section('title', 'Detail Pengajuan')

@section('content')

<div class="row g-4">

    <div class="col-lg-7">
        <div class="card p-4 mb-4">

            <h5 class="fw-bold mb-3">Informasi Siswa</h5>

            <table class="table">
                <tr>
                    <th>Nama Siswa</th>
                    <td>{{ $application->student->user->name }}</td>
                </tr>
                <tr>
                    <th>NIS</th>
                    <td>{{ $application->student->nis }}</td>
                </tr>
                <tr>
                    <th>Kelas</th>
                    <td>{{ $application->student->class_name }}</td>
                </tr>
                <tr>
                    <th>Penghasilan</th>
                    <td>
                        Rp{{ number_format($application->parent_income, 0, ',', '.') }}
                    </td>
                </tr>
                <tr>
                    <th>Jumlah Tanggungan</th>
                    <td>{{ $application->dependents }} orang</td>
                </tr>
                <tr>
                    <th>Pekerjaan Orang Tua</th>
                    <td>{{ ucfirst(str_replace('_', ' ', $application->parent_job)) }}</td>
                </tr>
                <tr>
                    <th>Status Rumah</th>
                    <td>{{ ucfirst($application->house_status) }}</td>
                </tr>
                <tr>
                    <th>Dokumen SKTM</th>
                    <td>
                        <a href="{{ route('applications.document', $application) }}"
                           class="btn btn-sm btn-outline-primary">
                            <i class="bi bi-download"></i> Download
                        </a>
                    </td>
                </tr>
                <tr>
                    <th>Status Pengajuan</th>
                    <x-status-badge :status="$application->status" />
                </tr>
            </table>
@if($application->status === 'revision')

    <div class="alert alert-warning">

        <h6 class="fw-bold">
            Pengajuan Memerlukan Perbaikan
        </h6>

        <p>{{ $application->revision_note }}</p>

        @if(auth()->user()->role === 'student')

            <a href="{{ route('applications.edit', $application) }}"
               class="btn btn-warning">

                <i class="bi bi-pencil-square me-1"></i>
                Perbaiki Pengajuan

            </a>

        @endif

    </div>

@endif
            @if(auth()->user()->role === 'operator' && $application->status === 'submitted')

                <div class="alert alert-info">
                    Pastikan data dan dokumen telah diperiksa sebelum melakukan verifikasi.
                </div>

                <div class="d-flex gap-2">

                    <form method="POST"
                          action="{{ route('applications.verify', $application) }}">
                        @csrf
                        @method('PATCH')

                        <button class="btn btn-success"
                                onclick="return confirm('Verifikasi dokumen dan jalankan penilaian?')">
                            Verifikasi & Penilaian
                        </button>
                    </form>

                    <button type="button"
                            class="btn btn-outline-warning"
                            data-bs-toggle="modal"
                            data-bs-target="#revisionModal">

                        <i class="bi bi-pencil-square me-1"></i>
                        Perlu Perbaikan

                    </button>

                </div>

            @endif

            @if(auth()->user()->role === 'assessor')

                @if($application->status === 'recommended')
                    <a href="{{ route('surveys.create', $application) }}"
                       class="btn btn-primary">
                        Isi Hasil Survei
                    </a>
                @endif

                @if($application->status === 'under_review')
                    <form method="POST"
                          action="{{ route('applications.recommend', $application) }}">
                        @csrf
                        @method('PATCH')

                        <button class="btn btn-primary"
                                onclick="return confirm('Rekomendasikan siswa untuk survei?')">
                            Rekomendasikan Survei
                        </button>
                    </form>
                @endif

            @endif

        </div>
    </div>

    <div class="col-lg-5">
<x-application-timeline :application="$application" />
        <div class="card p-4 mb-4">
            <h5 class="fw-bold">Hasil Penilaian</h5>

            @if($application->assessment)

                <div class="text-center my-4">
                    <h1 class="display-4 fw-bold text-primary">
                        {{ $application->assessment->total_score }}
                    </h1>
                    <span class="text-muted">Total Skor / 100</span>
                </div>

                @php
                    $criteria = [
                        'income' => ['Penghasilan', 40],
                        'dependents' => ['Tanggungan', 25],
                        'job' => ['Pekerjaan', 20],
                        'house' => ['Status Rumah', 15],
                    ];
                @endphp

                @foreach($criteria as $key => [$label, $max])

                    @php
                        $score = $application->assessment->score_details[$key] ?? 0;
                    @endphp

                    <div class="mb-3">

                        <div class="d-flex justify-content-between">
                            <small>{{ $label }}</small>
                            <small>{{ $score }} / {{ $max }}</small>
                        </div>

                        <div class="progress" style="height: 8px">
                            <div class="progress-bar"
                                 style="width: {{ ($score / $max) * 100 }}%">
                            </div>
                        </div>

                    </div>

                @endforeach

                <div class="alert alert-info mb-0">
                    {{ $application->assessment->recommendation === 'recommended'
                        ? 'Direkomendasikan untuk survei rumah.'
                        : 'Memerlukan tinjauan lanjutan oleh asesor.' }}
                </div>

            @else

                <p class="text-muted mt-3">
                    Penilaian tersedia setelah dokumen diverifikasi.
                </p>

            @endif
        </div>

        @if($application->survey)
            <div class="card p-4">
                <h5 class="fw-bold">Hasil Survei Rumah</h5>

                <p>
                    <strong>Tanggal:</strong>
                    {{ $application->survey->survey_date->format('d-m-Y') }}
                </p>

                <p>
                    <strong>Asesor:</strong>
                    {{ $application->survey->assessor->name }}
                </p>

                <p>
                    <strong>Catatan:</strong><br>
                    {{ $application->survey->notes }}
                </p>

                <p>
                    <strong>Keputusan:</strong>
                    {{ ucfirst($application->survey->decision) }}
                </p>
            </div>
        @endif

    </div>
</div>

<a href="{{ route('applications.index') }}"
   class="btn btn-secondary mt-3">
    Kembali
</a>

@if(auth()->user()->role === 'operator'
    && $application->status === 'submitted')

<div class="modal fade"
     id="revisionModal"
     tabindex="-1">

    <div class="modal-dialog modal-dialog-centered">

        <form method="POST"
              action="{{ route('applications.revision', $application) }}"
              class="modal-content">

            @csrf
            @method('PATCH')

            <div class="modal-header">

                <h5 class="modal-title fw-bold">
                    Permintaan Perbaikan
                </h5>

                <button type="button"
                        class="btn-close"
                        data-bs-dismiss="modal">
                </button>

            </div>

            <div class="modal-body">

                <label class="form-label">
                    Alasan Perbaikan
                </label>

                <textarea name="revision_note"
                          class="form-control"
                          rows="5"
                          minlength="5"
                          maxlength="1000"
                          placeholder="Contoh: Dokumen SKTM kurang jelas..."
                          required>{{ old('revision_note') }}</textarea>

                <small class="text-muted">
                    Catatan ini akan ditampilkan kepada siswa.
                </small>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-light"
                        data-bs-dismiss="modal">
                    Batal
                </button>

                <button class="btn btn-warning">
                    Kirim Permintaan
                </button>

            </div>

        </form>

    </div>

</div>

@endif
@endsection