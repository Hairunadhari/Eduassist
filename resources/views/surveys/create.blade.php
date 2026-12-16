@extends('layouts.main')

@section('title', 'Input Hasil Survei')

@section('content')

<div class="card p-4">

    <h5 class="fw-bold mb-3">
        Survei Rumah - {{ $application->student->user->name }}
    </h5>

    <div class="alert alert-info">
        Skor penilaian awal:
        <strong>{{ $application->assessment?->total_score }}</strong>

        <br>

        Keputusan akhir harus berdasarkan hasil survei dan pemeriksaan asesor.
    </div>

    <form action="{{ route('surveys.store', $application) }}"
          method="POST">

        @csrf

        <div class="mb-3">
            <label class="form-label">Tanggal Survei</label>

            <input type="date"
                   name="survey_date"
                   class="form-control"
                   value="{{ old('survey_date', now()->format('Y-m-d')) }}"
                   max="{{ now()->format('Y-m-d') }}"
                   required>
        </div>

        <div class="mb-3">
            <label class="form-label">Catatan Hasil Survei</label>

            <textarea name="notes"
                      class="form-control"
                      rows="6"
                      placeholder="Jelaskan kondisi rumah, ekonomi keluarga, dan hasil pemeriksaan..."
                      required>{{ old('notes') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Keputusan Akhir</label>

            <select name="decision" class="form-select" required>
                <option value="">Pilih keputusan</option>

                <option value="approved"
                    @selected(old('decision') === 'approved')>
                    Layak Menerima Bantuan
                </option>

                <option value="rejected"
                    @selected(old('decision') === 'rejected')>
                    Tidak Layak Menerima Bantuan
                </option>
            </select>
        </div>

        <a href="{{ route('surveys.index') }}"
           class="btn btn-secondary">
            Kembali
        </a>

        <button class="btn btn-primary">
            Simpan Hasil Survei
        </button>

    </form>

</div>

@endsection