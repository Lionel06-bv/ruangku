@php $tampil = $b->statusTampil(); @endphp
<article class="rk-tiket {{ in_array($tampil, ['dibatalkan', 'kedaluwarsa', 'selesai']) ? 'redup' : '' }}">
    <div class="rk-tiket-tanggal">
        <span class="tgl">{{ $b->tanggal->format('j') }}</span>
        <span class="bln">{{ tanggal_rk($b->tanggal, 'M Y') }}</span>
    </div>

    <div>
        <div class="d-flex flex-wrap align-items-center gap-2">
            <span class="rk-plat">{{ $b->ruangan->kode }}</span>
            <span class="rk-kecil rk-redup">{{ tanggal_rk($b->tanggal, 'l') }}, {{ $b->rentangJam() }}</span>
        </div>
        <h3>{{ $b->keperluan }}</h3>
        <div class="rk-meta">
            <span><i class="bi bi-door-open"></i>{{ $b->ruangan->nama }}@if($b->ruangan->trashed()) ({{ __('diarsipkan') }})@endif</span>
            <span><i class="bi bi-people"></i>{{ __(':n orang', ['n' => $b->jumlah_peserta]) }}</span>
            <span><i class="bi bi-clock"></i>{{ durasi_rk($b->durasiMenit()) }}</span>
        </div>
        @if($b->catatan_admin)
            <div class="rk-tiket-catatan {{ $b->status }}">
                <strong>{{ __('Catatan admin') }}:</strong> {{ $b->catatan_admin }}
            </div>
        @endif
    </div>

    <div class="rk-tiket-aksi">
        <x-status :status="$tampil" />
        @if($b->bisaDibatalkan())
            <form method="POST" action="{{ route('booking.cancel', $b) }}" data-confirm="{{ __('Batalkan peminjaman ini? Jadwal yang dibatalkan dapat diajukan oleh peminjam lain.') }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-sm btn-rk-bahaya">{{ __('Batalkan') }}</button>
            </form>
        @endif
    </div>
</article>
