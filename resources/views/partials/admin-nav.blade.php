@php
    $menuAdmin = [
        ['admin.dashboard', 'admin.dashboard', 'grid-3x3-gap', 'ringkasan'],
        ['admin.peminjaman.index', 'admin.peminjaman.*', 'calendar2-check', 'peminjaman'],
        ['admin.ruangan.index', 'admin.ruangan.*', 'door-open', 'ruangan'],
        ['admin.gedung.index', 'admin.gedung.*', 'building', 'gedung'],
        ['admin.fasilitas.index', 'admin.fasilitas.*', 'projector', 'fasilitas'],
    ];
@endphp

<nav class="rk-admin-nav" aria-label="{{ __('Menu admin') }}">
    @foreach($menuAdmin as [$route, $pola, $ikon, $label])
        <a href="{{ route($route) }}" class="{{ request()->routeIs($pola) ? 'aktif' : '' }}" @if(request()->routeIs($pola)) aria-current="page" @endif>
            <i class="bi bi-{{ $ikon }}"></i>
            {{ __('menu.admin.' . $label) }}
            @if($label === 'peminjaman' && $jumlahMenunggu > 0)
                <span class="rk-angka-kecil">{{ $jumlahMenunggu }}</span>
            @endif
        </a>
    @endforeach
</nav>
