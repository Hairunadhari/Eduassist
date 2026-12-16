@extends('layouts.main')

@section('title', 'Pengajuan Bantuan')

@section('content')

<div class="card p-4">

    <div class="d-flex justify-content-between mb-4">
        <h5 class="fw-bold">Daftar Pengajuan</h5>

        @if(auth()->user()->role === 'student')
            <a href="{{ route('applications.create') }}"
               class="btn btn-primary">
                <i class="bi bi-plus"></i> Buat Pengajuan
            </a>
        @endif
    </div>

    <form method="GET" class="row g-2 mb-4">

        <div class="col-md-5">
            <input type="text"
                   name="search"
                   class="form-control"
                   placeholder="Cari nama atau NIS..."
                   value="{{ request('search') }}">
        </div>

        <div class="col-md-4">
            <select name="status" class="form-select">
                <option value="">Semua Status</option>

                @foreach([
                    'submitted' => 'Menunggu Verifikasi',
                    'revision' => 'Perlu Perbaikan',
                    'recommended' => 'Rekomendasi Survei',
                    'under_review' => 'Tinjauan Asesor',
                    'approved' => 'Disetujui',
                    'rejected' => 'Ditolak'
                ] as $value => $label)
                    <option value="{{ $value }}"
                        @selected(request('status') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary">Filter</button>

            <a href="{{ route('applications.index') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>
        </div>

    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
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
                        <td>{{ $applications->firstItem() + $loop->index }}</td>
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
                        <td colspan="7" class="text-center py-4 text-muted">
                            Data pengajuan tidak ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $applications->links() }}

</div>

@endsection