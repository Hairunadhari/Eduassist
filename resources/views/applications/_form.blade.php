@php
    $application = $application ?? null;
@endphp

<div class="row g-4">

    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Penghasilan Orang Tua / Bulan
        </label>

        <div class="input-group">
            <span class="input-group-text">Rp</span>

            <input type="number"
                   name="parent_income"
                   class="form-control"
                   value="{{ old('parent_income', $application?->parent_income) }}"
                   min="0"
                   required>
        </div>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Jumlah Tanggungan
        </label>

        <input type="number"
               name="dependents"
               class="form-control"
               value="{{ old('dependents', $application?->dependents) }}"
               min="1"
               required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Pekerjaan Orang Tua
        </label>

        <select name="parent_job"
                class="form-select"
                required>

            <option value="">Pilih pekerjaan</option>

            @foreach([
                'unemployed' => 'Tidak Bekerja',
                'irregular' => 'Pekerja Tidak Tetap',
                'self_employed' => 'Wiraswasta',
                'permanent' => 'Pekerja Tetap'
            ] as $value => $label)

                <option value="{{ $value }}"
                    @selected(old('parent_job', $application?->parent_job) === $value)>
                    {{ $label }}
                </option>

            @endforeach

        </select>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">
            Status Rumah
        </label>

        <select name="house_status"
                class="form-select"
                required>

            <option value="">Pilih status rumah</option>

            @foreach([
                'shared' => 'Menumpang',
                'rented' => 'Kontrak / Sewa',
                'owned' => 'Milik Sendiri'
            ] as $value => $label)

                <option value="{{ $value }}"
                    @selected(old('house_status', $application?->house_status) === $value)>
                    {{ $label }}
                </option>

            @endforeach

        </select>
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">
            Dokumen SKTM
        </label>

        @if($application)
            <div class="alert alert-light border">
                <i class="bi bi-file-earmark-check text-success"></i>

                Dokumen sebelumnya tersedia.

                <a href="{{ route('applications.document', $application) }}">
                    Download dokumen
                </a>
            </div>
        @endif

        <div class="upload-area">
            <i class="bi bi-cloud-arrow-up fs-1 text-primary"></i>

            <p class="fw-semibold mb-2">
                Unggah Dokumen Pendukung
            </p>

            <input type="file"
                   name="sktm"
                   class="form-control"
                   accept=".pdf,.jpg,.jpeg,.png"
                   @required(!$application)>

            <small class="text-muted d-block mt-2">
                PDF, JPG, PNG. Maksimal 2 MB.
            </small>

            @if($application)
                <small class="text-muted">
                    Kosongkan jika tidak ingin mengganti dokumen.
                </small>
            @endif
        </div>
    </div>

</div>