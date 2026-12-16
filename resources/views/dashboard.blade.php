@extends('layouts.main')

@section('title', 'Dashboard')

@section('content')
<div class="welcome-banner">

    <div class="d-flex justify-content-between align-items-center">

        <div>

            <span class="small opacity-75">
                EDUCATION ASSISTANCE SYSTEM
            </span>

            <h3 class="fw-bold mt-2">
                Selamat datang, {{ auth()->user()->name }}!
            </h3>

            <p class="mb-0 opacity-75">

                @if(auth()->user()->role === 'student')

                    Pantau dan kelola pengajuan bantuan pendidikan Anda.

                @elseif(auth()->user()->role === 'operator')

                    Kelola pengajuan siswa dan verifikasi dokumen secara efisien.

                @else

                    Pantau hasil penilaian dan prioritas survei siswa.

                @endif

            </p>

        </div>

        <i class="bi bi-mortarboard display-3 opacity-50 d-none d-md-block"></i>

    </div>

</div>
<div class="row g-3 mb-4">

    @php
        $cards = [
            ['total', 'Total Pengajuan', 'folder', 'primary'],
            ['submitted', 'Menunggu Verifikasi', 'clock', 'warning'],
            ['recommended', 'Rekomendasi Survei', 'house', 'info'],
            ['under_review', 'Tinjauan Asesor', 'search', 'secondary'],
            ['approved', 'Disetujui', 'check-circle', 'success'],
            ['rejected', 'Ditolak', 'x-circle', 'danger'],
        ];
    @endphp

    @foreach($cards as [$key, $label, $icon, $color])

    <div class="col-md-6 col-xl-4">

        <div class="card stat-card">

            <div class="d-flex justify-content-between align-items-center">

                <div>

                    <div class="stat-label">
                        {{ $label }}
                    </div>

                    <div class="stat-value">
                        {{ number_format($statistics[$key], 0, ',', '.') }}
                    </div>

                </div>

                <div class="stat-icon bg-{{ $color }}-subtle text-{{ $color }}">

                    <i class="bi bi-{{ $icon }}"></i>

                </div>

            </div>

        </div>

    </div>

@endforeach

</div>

<div class="card p-4">
    <div class="d-flex justify-content-between mb-3">
        <h5 class="fw-bold">Pengajuan Terbaru</h5>

        <a href="{{ route('applications.index') }}"
           class="btn btn-sm btn-outline-primary">
            Lihat Semua
        </a>
    </div>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Penghasilan</th>
                    <th>Skor</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($applications as $application)
                    <tr>
                        <td>{{ $application->student->nis }}</td>
                        <td>{{ $application->student->user->name }}</td>
                        <td>
                            Rp{{ number_format($application->parent_income, 0, ',', '.') }}
                        </td>
                        <td>{{ $application->assessment?->total_score ?? '-' }}</td>
                        <td>
                            <x-status-badge :status="$application->status" />
                        </td>
                        <td>
                            <a href="{{ route('applications.show', $application) }}"
                               class="btn btn-sm btn-outline-primary">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Belum ada pengajuan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection