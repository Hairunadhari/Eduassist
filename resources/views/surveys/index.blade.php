@extends('layouts.main')

@section('title', 'Survei Rumah')

@section('content')

<div class="card p-4">

    <h5 class="fw-bold mb-3">Daftar Kandidat Survei Rumah</h5>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>NIS</th>
                    <th>Nama Siswa</th>
                    <th>Kelas</th>
                    <th>Total Skor</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($applications as $application)
                    <tr>
                        <td>{{ $application->student->nis }}</td>
                        <td>{{ $application->student->user->name }}</td>
                        <td>{{ $application->student->class_name }}</td>
                        <td>{{ $application->assessment?->total_score }}</td>
                        <td>
                            <a href="{{ route('surveys.create', $application) }}"
                               class="btn btn-sm btn-primary">
                                Isi Hasil Survei
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            Belum ada kandidat survei.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $applications->links() }}

</div>

@endsection