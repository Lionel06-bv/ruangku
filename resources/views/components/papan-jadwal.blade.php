@props([
    'baris' => [],
    'judul' => null,
    'keterangan' => null,
    'animasi' => false,
    'kosong' => null,
])

@php
    $buka = 7 * 60;
    $rentang = 14 * 60;
    $keMenit = fn($jam) => ((int)substr($jam, 0, 2)) * 60 + (int)substr($jam, 3, 2);
    $sekarangMenit = now()->hour * 60 + now()->minute;
    $hariIni = today()->toDateString();
@endphp

<section {{ $attributes->merge(['class' => 'rk-papan']) }} >
    @if($judul)
        <div class="rk-papan-kepala">
            <h2>{{ $judul }}</h2>
            @if($keterangan)
                <span>{{ $keterangan }}</span>
            @endif
        </div>
    @endif

    @if(count($baris) === 0)
        <p class="rk-papan-kosong mb-0">{{ $kosong ?? __('Belum ada jadwal yang disetujui.') }}</p>
    @else
        <div class="rk-papan-jam" aria-hidden="true">
            <span></span>
            <ol>
                @foreach([7, 9, 11, 13, 15, 17, 19] as $jam)
                    <li>{{ jam_rk(sprintf('%02d:00', $jam)) }}</li>
                @endforeach
            </ol>
        </div>

        @foreach($baris as $b)
            <div class="rk-papan-baris">
                @if(!empty($b['url']))
                    <a href="{{ $b['url'] }}" class="rk-papan-label">{{ $b['label'] }}@if(!empty($b['sub']))<small>{{ $b['sub'] }}</small>@endif</a>
                @else
                    <span class="rk-papan-label">{{ $b['label'] }}@if(!empty($b['sub']))<small>{{ $b['sub'] }}</small>@endif</span>
                @endif

                <div class="rk-trek" role="list" aria-label="{{ __('Jadwal :label', ['label' => $b['label']]) }}">
                    @foreach($b['booking'] as $booking)
                        @php
                            $mulai = max($keMenit($booking->jam_mulai), $buka);
                            $selesai = min($keMenit($booking->jam_selesai), $buka + $rentang);
                            $kiri = ($mulai - $buka) / $rentang * 100;
                            $lebar = max(($selesai - $mulai) / $rentang * 100, 1.5);
                            $lewat = $b['tanggal'] < $hariIni || ($b['tanggal'] === $hariIni && $keMenit($booking->jam_selesai) <= $sekarangMenit);
                        @endphp
                        <span class="rk-blok {{ $lewat ? 'lewat' : '' }}" role="listitem" tabindex="0"
                              style="left: {{ round($kiri, 2) }}%; width: {{ round($lebar, 2) }}%"
                              data-tip="{{ $booking->rentangJam() }}, {{ $booking->keperluan }}">{{ jam_rk($booking->jam_mulai) }}</span>
                    @endforeach

                    @if($b['tanggal'] === $hariIni && $sekarangMenit > $buka && $sekarangMenit < $buka + $rentang)
                        <span class="rk-sekarang" style="left: {{ round(($sekarangMenit - $buka) / $rentang * 100, 2) }}%" aria-hidden="true"></span>
                    @endif
                </div>
            </div>
        @endforeach

        <div class="rk-papan-legenda">
            <span><i></i>{{ __('Disetujui') }}</span>
            <span><i class="lewat"></i>{{ __('Sudah lewat') }}</span>
            <span><i class="garis"></i>{{ __('Sekarang') }}</span>
        </div>
    @endif
</section>
