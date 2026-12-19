@php
    $flavor = match ($item->nama_produk) {
        'Choco Lava Cookies' => 'lava',
        'Matcha White Choco' => 'matcha',
        'Butter Classic' => 'butter',
        default => 'gift',
    };
@endphp
<div class="cookie-art {{ $flavor }}" role="img" aria-label="Ilustrasi {{ $item->nama_produk }}"></div>
