@extends('layouts.main')

@section('title', 'Hasil Penilaian')

@section('content')

<div class="card p-4">

    <h5 class="fw-bold">Peringkat Penilaian Siswa</h5>

    <p class="text-muted">
        Data diurutkan berdasarkan skor kelayakan tertinggi.
    </p>

    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <select name="recommendation" class="form-select">
                <option value="">Semua Rekomendasi</option>

                <option value="recommended"
                    @selected(request('recommendation') === 'recommended')>
                    Direkomendasikan
                </option>

                <option value="under_review"
                    @selected(request('recommendation') === 'under_review')>
                    Tinjauan Asesor
                </option>
            </select>
        </div>

        <div class="col-md-3">
            <button class="btn btn-primary">Filter</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Siswa</th>
                    <th>Penghasilan</th>
                    <th>Tanggungan</th>
                    <th>Pekerjaan</th>
                    <th>Rumah</th>
                    <th>Total Skor</th>
                    <th>Rekomendasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($assessments as $assessment)
                    <tr>
                        <td>{{ $assessments->firstItem() + $loop->index }}</td>
                        <td>{{ $assessment->application->student->user->name }}</td>
                        <td>{{ $assessment->score_details['income'] }}</td>
                        <td>{{ $assessment->score_details['dependents'] }}</td>
                        <td>{{ $assessment->score_details['job'] }}</td>
                        <td>{{ $assessment->score_details['house'] }}</td>

                        <td class="fw-bold text-primary">
                            {{ $assessment->total_score }}
                        </td>

                        <td>
                            @if($assessment->recommendation === 'recommended')
                                <span class="badge text-bg-success">
                                    Survei
                                </span>
                            @else
                                <span class="badge text-bg-warning">
                                    Tinjauan
                                </span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('applications.show', $assessment->application) }}"
                               class="btn btn-sm btn-outline-primary">
                                Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center text-muted py-4">
                            Belum ada hasil penilaian.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $assessments->links() }}

</div>

@endsection