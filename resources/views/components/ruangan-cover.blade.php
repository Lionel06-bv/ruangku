@props(['ruangan', 'tampilKode' => true])

@php
    $warnaGedung = ['A' => '#EEF3FC', 'B' => '#F1F3F6', 'C' => '#F2F0FA', 'D' => '#FBF5EC'];
    $latar = $warnaGedung[$ruangan->gedung->kode ?? 'A'] ?? '#EEF3FC';
    $garis = '#9AA8BB';
    $madu = '#2457C5';
@endphp

<div {{ $attributes->merge(['class' => 'rk-sampul']) }} style="background: {{ $latar }}">
    @if($tampilKode)
        <span class="rk-plat">{{ $ruangan->kode }}</span>
    @endif

    @if($ruangan->foto)
        <img src="{{ $ruangan->fotoUrl() }}" alt="{{ __('Foto :nama', ['nama' => $ruangan->nama]) }}" loading="lazy">
    @else
        <svg viewBox="0 0 400 260" preserveAspectRatio="xMidYMid slice" role="img" aria-label="{{ __('Denah :nama', ['nama' => $ruangan->nama]) }}">
            <rect width="400" height="260" fill="{{ $latar }}"/>
            <path d="M296 226 H40 V34 H360 V226 H340" fill="none" stroke="{{ $garis }}" stroke-width="3" stroke-linejoin="round"/>
            <path d="M296 226 A44 44 0 0 1 340 182" fill="none" stroke="{{ $madu }}" stroke-width="2" stroke-dasharray="4 4"/>
            <line x1="340" y1="226" x2="340" y2="182" stroke="{{ $madu }}" stroke-width="3" stroke-linecap="round"/>

            @switch($ruangan->tipe)
                @case('kelas')
                    <line x1="130" y1="50" x2="270" y2="50" stroke="{{ $madu }}" stroke-width="5" stroke-linecap="round"/>
                    <rect x="176" y="64" width="48" height="14" rx="3" fill="none" stroke="{{ $garis }}" stroke-width="2"/>
                    @for($baris = 0; $baris < 4; $baris++)
                        @for($kolom = 0; $kolom < 5; $kolom++)
                            <rect x="{{ 66 + $kolom * 56 }}" y="{{ 100 + $baris * 28 }}" width="38" height="11" rx="2.5" fill="none" stroke="{{ $garis }}" stroke-width="2"/>
                            <circle cx="{{ 85 + $kolom * 56 }}" cy="{{ 118 + $baris * 28 }}" r="3" fill="{{ $garis }}"/>
                        @endfor
                    @endfor
                    @break

                @case('lab')
                    <line x1="140" y1="50" x2="260" y2="50" stroke="{{ $madu }}" stroke-width="5" stroke-linecap="round"/>
                    @for($baris = 0; $baris < 3; $baris++)
                        <rect x="62" y="{{ 78 + $baris * 46 }}" width="276" height="14" rx="3" fill="none" stroke="{{ $garis }}" stroke-width="2"/>
                        @for($kolom = 0; $kolom < 6; $kolom++)
                            <rect x="{{ 72 + $kolom * 45 }}" y="{{ 71 + $baris * 46 }}" width="20" height="9" rx="1.5" fill="{{ $kolom % 2 ? $garis : $madu }}" opacity=".9"/>
                            <circle cx="{{ 82 + $kolom * 45 }}" cy="{{ 103 + $baris * 46 }}" r="3" fill="{{ $garis }}"/>
                        @endfor
                    @endfor
                    @break

                @case('rapat')
                    <line x1="50" y1="92" x2="50" y2="168" stroke="{{ $madu }}" stroke-width="5" stroke-linecap="round"/>
                    <ellipse cx="205" cy="130" rx="108" ry="40" fill="none" stroke="{{ $garis }}" stroke-width="2.5"/>
                    @for($i = 0; $i < 14; $i++)
                        @php $sudut = deg2rad($i * (360 / 14)); @endphp
                        <circle cx="{{ round(205 + 130 * cos($sudut), 1) }}" cy="{{ round(130 + 60 * sin($sudut), 1) }}" r="7" fill="none" stroke="{{ $garis }}" stroke-width="2"/>
                    @endfor
                    <circle cx="205" cy="130" r="5" fill="{{ $madu }}"/>
                    @break

                @case('aula')
                    <rect x="92" y="46" width="216" height="34" rx="4" fill="{{ $madu }}" opacity=".9"/>
                    @for($baris = 0; $baris < 6; $baris++)
                        @for($x = 70; $x <= 330; $x += 15)
                            @php $lengkung = round(pow(($x - 200) / 130, 2) * 8, 1); @endphp
                            <circle cx="{{ $x }}" cy="{{ 104 + $baris * 18 - $lengkung }}" r="3" fill="{{ $garis }}"/>
                        @endfor
                    @endfor
                    @break

                @default
                    @for($y = 54; $y < 220; $y += 18)
                        <line x1="46" y1="{{ $y }}" x2="336" y2="{{ $y }}" stroke="{{ $garis }}" stroke-width="1" opacity=".35"/>
                    @endfor
                    <line x1="352" y1="46" x2="352" y2="168" stroke="{{ $madu }}" stroke-width="6" stroke-linecap="round"/>
                    <circle cx="150" cy="120" r="12" fill="none" stroke="{{ $garis }}" stroke-width="2.5"/>
                    <circle cx="210" cy="96" r="12" fill="none" stroke="{{ $garis }}" stroke-width="2.5"/>
                    <circle cx="246" cy="150" r="12" fill="none" stroke="{{ $garis }}" stroke-width="2.5"/>
                    <path d="M150 120 Q 180 80 210 96 T 246 150" fill="none" stroke="{{ $madu }}" stroke-width="2" stroke-dasharray="5 6"/>
            @endswitch
        </svg>
    @endif
</div>
