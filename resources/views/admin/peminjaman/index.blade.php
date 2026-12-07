@extends('layouts.admin')

@section('title', __('Pengajuan peminjaman'))
@section('admin_sub', __('Periksa jadwal, lalu setujui atau tolak dengan catatan.'))
@section('admin_judul', __('Pengajuan peminjaman'))

@section('admin_content')
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
        <nav class="rk-tab mb-0" aria-label="{{ __('Saring status') }}">
            @foreach([...\App\Models\Booking::STATUS, 'semua'] as $s)
                <a href="{{ route('admin.peminjaman.index', ['status' => $s, 'ruangan' => request('ruangan')]) }}" class="{{ $statusAktif === $s ? 'aktif' : '' }}">
                    {{ __('label.status.' . $s) }}
                    @if($s !== 'semua')<small>{{ $hitung[$s] ?? 0 }}</small>@endif
                </a>
            @endforeach
        </nav>

        <form method="GET" class="d-flex gap-2">
            <input type="hidden" name="status" value="{{ $statusAktif }}">
            <select name="ruangan" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="{{ __('Saring ruangan') }}">
                <option value="">{{ __('Semua ruangan') }}</option>
                @foreach($daftarRuangan as $r)
                    <option value="{{ $r->id }}" @selected(request('ruangan') == $r->id)>{{ $r->kode }} {{ $r->nama }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @forelse($daftar as $b)
        @php
            $tampil = $b->statusTampil();
            $bentrok = $b->bentrokDengan;
        @endphp
        <article class="rk-pengajuan">
            <div class="waktu">
                <span class="rk-plat mb-2">{{ $b->ruangan->kode }}</span>
                <strong>{{ tanggal_rk($b->tanggal, 'D, j M Y') }}</strong>
                <span>{{ $b->rentangJam() }} ({{ durasi_rk($b->durasiMenit()) }})</span>
            </div>

            <div>
                <div class="fw-semibold mb-1">{{ $b->keperluan }}</div>
                <div class="rk-meta">
                    <span><i class="bi bi-door-open"></i>{{ $b->ruangan->nama }}</span>
                    <span><i class="bi bi-people"></i>{{ $b->jumlah_peserta }} / {{ $b->ruangan->kapasitas }}</span>
                </div>
                @if($b->keterangan)
                    <div class="rk-kecil rk-redup mt-1"><i class="bi bi-journal-text me-1"></i>{{ $b->keterangan }}</div>
                @endif
                @if($b->catatan_admin)
                    <div class="rk-tiket-catatan {{ $b->status }}">{{ $b->catatan_admin }}</div>
                @endif
                @if($bentrok)
                    <div class="bentrok mt-1"><i class="bi bi-exclamation-triangle me-1"></i>{{ __('Bentrok dengan jadwal :nama yang sudah disetujui.', ['nama' => $bentrok->user->name]) }}</div>
                @endif
            </div>

            <div class="orang">
                <span class="rk-avatar" aria-hidden="true">{{ $b->user->inisial() }}</span>
                <div>
                    <div class="fw-semibold">{{ $b->user->name }}</div>
                    <div class="rk-kecil rk-redup">
                        {{ $b->user->profile?->labelTipe() }}
                        @if($b->user->profile?->nama_organisasi)
                            <br>{{ $b->user->profile->nama_organisasi }}
                        @endif
                    </div>
                    <div class="rk-kecil rk-redup">{{ $b->user->profile?->nomor_induk }}</div>
                </div>
            </div>

            <div class="aksi">
                @if($tampil === 'menunggu')
                    <form method="POST" action="{{ route('admin.peminjaman.approve', $b) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-rk" @disabled($bentrok)><i class="bi bi-check2 me-1"></i>{{ __('Setujui') }}</button>
                    </form>
                    <button type="button" class="btn btn-sm btn-rk-bahaya" data-bs-toggle="modal" data-bs-target="#modalTolak"
                            data-action="{{ route('admin.peminjaman.reject', $b) }}" data-nama="{{ $b->user->name }}">
                        {{ __('Tolak') }}
                    </button>
                @else
                    <div class="text-end">
                        <x-status :status="$tampil" />
                        @if($b->diproses_pada)
                            <div class="rk-kecil rk-redup mt-1">{{ $b->diproses_pada->locale(app()->getLocale())->diffForHumans() }}</div>
                        @endif
                    </div>
                @endif
            </div>
        </article>
    @empty
        <div class="rk-kosong">
            <i class="bi bi-inbox"></i>
            <h3>{{ $statusAktif === 'menunggu' ? __('Tidak ada pengajuan yang menunggu') : __('Belum ada data') }}</h3>
            <p>{{ __('Pengajuan baru dari peminjam akan muncul di sini.') }}</p>
        </div>
    @endforelse

    {{ $daftar->links() }}

    <div class="modal fade" id="modalTolak" tabindex="-1" aria-labelledby="judulModalTolak" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" class="modal-content">
                @csrf
                @method('PATCH')
                <div class="modal-header">
                    <h2 class="modal-title h5" id="judulModalTolak">{{ __('Tolak pengajuan') }} <span data-nama-peminjam class="d-block rk-kecil rk-redup fw-normal mt-1"></span></h2>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="{{ __('Tutup') }}"></button>
                </div>
                <div class="modal-body">
                    <label for="catatan_admin" class="form-label">{{ __('Alasan penolakan') }}</label>
                    <textarea id="catatan_admin" name="catatan_admin" rows="3" class="form-control" minlength="5" maxlength="300" required
                              placeholder="{{ __('Contoh: ruangan dipakai untuk ujian pada jam tersebut') }}"></textarea>
                    <div class="form-text">{{ __('Alasan ini akan terlihat oleh peminjam.') }}</div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-rk-lembut" data-bs-dismiss="modal">{{ __('menu.tombol.batal') }}</button>
                    <button type="submit" class="btn btn-rk-bahaya">{{ __('Tolak pengajuan') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
