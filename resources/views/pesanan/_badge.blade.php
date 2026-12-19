@php
    $warna = match($status) {
        'Menunggu Verifikasi' => 'warning text-dark',
        'Sedang Dipanggang' => 'info text-dark',
        'Siap Dikirim' => 'primary',
        'Selesai' => 'success',
        'Dibatalkan' => 'danger',
        default => 'secondary',
    };
@endphp
<span class="badge bg-{{ $warna }}">{{ $status }}</span>
