@props(['status'])

@php
    $statuses = [
        'submitted' => [
            'Menunggu Verifikasi',
            '#fef3c7',
            '#92400e'
        ],
        'revision' => [
            'Perlu Perbaikan',
            '#ffedd5',
            '#c2410c'
        ],
        'verified' => [
            'Terverifikasi',
            '#dbeafe',
            '#1d4ed8'
        ],
        'recommended' => [
            'Rekomendasi Survei',
            '#dbeafe',
            '#1d4ed8'
        ],
        'under_review' => [
            'Tinjauan Asesor',
            '#ede9fe',
            '#6d28d9'
        ],
        'surveyed' => [
            'Sudah Disurvei',
            '#cffafe',
            '#0e7490'
        ],
        'approved' => [
            'Disetujui',
            '#dcfce7',
            '#166534'
        ],
        'rejected' => [
            'Ditolak',
            '#fee2e2',
            '#991b1b'
        ],
    ];

    [$label, $background, $color] =
        $statuses[$status] ?? [
            ucfirst($status),
            '#f1f5f9',
            '#475569'
        ];
@endphp

<span class="status-badge"
      style="background: {{ $background }}; color: {{ $color }}">

    <span class="status-dot"></span>

    {{ $label }}

</span>