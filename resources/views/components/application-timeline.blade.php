@props(['application'])

@php
    $status = $application->status;

    $steps = [
        [
            'title' => 'Pengajuan Dikirim',
            'description' => 'Data pengajuan telah diterima.',
            'state' => 'completed',
        ],
        [
            'title' => 'Verifikasi Dokumen',
            'description' => match($status) {
                'revision' => 'Dokumen memerlukan perbaikan.',
                'submitted' => 'Menunggu pemeriksaan operator.',
                default => 'Dokumen telah diverifikasi.',
            },
            'state' => in_array($status, ['submitted', 'revision'])
                ? 'current'
                : 'completed',
        ],
        [
            'title' => 'Penilaian Awal',
            'description' => $application->assessment
                ? 'Total skor: '.$application->assessment->total_score
                : 'Menunggu penilaian sistem.',
            'state' => $application->assessment
                ? 'completed'
                : ($status === 'verified' ? 'current' : 'pending'),
        ],
        [
            'title' => 'Survei Rumah',
            'description' => match($status) {
                'under_review' => 'Menunggu tinjauan asesor.',
                'recommended' => 'Menunggu pelaksanaan survei.',
                default => $application->survey
                    ? 'Survei telah dilaksanakan.'
                    : 'Belum dijadwalkan.',
            },
            'state' => $application->survey
                ? 'completed'
                : (in_array($status, ['recommended', 'under_review'])
                    ? 'current'
                    : 'pending'),
        ],
        [
            'title' => 'Keputusan Akhir',
            'description' => match($status) {
                'approved' => 'Layak menerima bantuan.',
                'rejected' => 'Tidak layak menerima bantuan.',
                default => 'Keputusan belum tersedia.',
            },
            'state' => in_array($status, ['approved', 'rejected'])
                ? 'completed'
                : ($status === 'surveyed' ? 'current' : 'pending'),
        ],
    ];
@endphp

<div class="card p-4 mb-4">

    <h5 class="fw-bold mb-4">
        Progres Pengajuan
    </h5>

    @foreach($steps as $step)

        <div class="timeline-item {{ $step['state'] }}">

            <div class="timeline-dot"></div>

            <div class="fw-semibold">
                {{ $step['title'] }}
            </div>

            <small class="text-muted">
                {{ $step['description'] }}
            </small>

        </div>

    @endforeach

</div>