@extends('layouts.app')

@section('title', $ruangan->nama)

@section('content')
    @php
        $barisJadwal = $jadwal->map(fn($daftar, $tanggal) => [
            'label' => tanggal_rk($tanggal, 'D, j M'),
            'sub' => \Illuminate\Support\Carbon::parse($tanggal)->isToday() ? __('Hari ini') : null,
            'tanggal' => $tanggal,
            'booking' => $daftar,
        ])->values()->all();
    @endphp

    <header class="rk-kepala">
        <div class="container">
            <nav class="rk-remah" aria-label="breadcrumb">
                <a href="{{ route('ruangan.index') }}">{{ __('menu.ruangan') }}</a><i class="bi bi-chevron-right"></i>{{ $ruangan->kode }}
            </nav>
            <div class="d-flex justify-content-between align-items-end gap-3 flex-wrap">
                <div>
                    <h1><span class="rk-plat rk-plat-besar align-middle me-2">{{ $ruangan->kode }}</span>{{ $ruangan->nama }}</h1>
                    <p class="rk-redup mb-0"><i class="bi bi-geo-alt me-1"></i>{{ $ruangan->gedung->nama }}, {{ __('lantai :n', ['n' => $ruangan->lantai]) }}</p>
                </div>
                <a href="{{ route('booking.create', $ruangan) }}" class="btn btn-rk">{{ __('Ajukan peminjaman') }}</a>
            </div>
        </div>
    </header>

    <div class="container rk-isi">
        <div class="row g-4 align-items-start">
            <div class="col-lg-6">
                <x-ruangan-cover :ruangan="$ruangan" class="rk-detail-sampul" :tampil-kode="false" />
            </div>

            <div class="col-lg-6">
                <div class="rk-panel">
                    <h2 class="rk-panel-judul">{{ __('Informasi ruangan') }}</h2>
                    <dl class="rk-fakta">
                        <div>
                            <dt>{{ __('Kapasitas') }}</dt>
                            <dd>{{ __(':n orang', ['n' => $ruangan->kapasitas]) }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('Tipe') }}</dt>
                            <dd>{{ $ruangan->labelTipe() }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('Gedung') }}</dt>
                            <dd>{{ $ruangan->gedung->kode }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('Lantai') }}</dt>
                            <dd>{{ $ruangan->lantai }}</dd>
                        </div>
                    </dl>

                    @if($ruangan->deskripsi)
                        <p class="mb-3">{{ $ruangan->deskripsi }}</p>
                    @endif

                    <h3 class="fs-6 fw-semibold mb-2">{{ __('Fasilitas') }}</h3>
                    @if($ruangan->fasilitas->isEmpty())
                        <p class="rk-redup mb-0">{{ __('Belum ada fasilitas yang dicatat.') }}</p>
                    @else
                        <ul class="rk-fasilitas-daftar">
                            @foreach($ruangan->fasilitas as $f)
                                <li><i class="bi bi-{{ $f->ikon }}" aria-hidden="true"></i>{{ $f->nama }}</li>
                            @endforeach
                        </ul>
                    @endif

                    @guest
                        <hr class="rk-pemisah">
                        <p class="rk-kecil rk-redup mb-0"><i class="bi bi-info-circle me-1"></i>{{ __('Pengajuan peminjaman memerlukan akun. Anda akan diarahkan ke halaman masuk.') }}</p>
                    @endguest
                </div>
            </div>
        </div>

        <div class="mt-4">
            <x-papan-jadwal :baris="$barisJadwal"
                            :judul="__('Jadwal terpakai 7 hari ke depan')"
                            :keterangan="__('Hanya peminjaman yang sudah disetujui')" />
        </div>

        @if($ruanganLain->isNotEmpty())
            <section class="mt-4">
                <h2 class="mb-3">{{ __('Ruangan lain dengan tipe yang sama') }}</h2>
                <div class="row g-3">
                    @foreach($ruanganLain as $r)
                        <div class="col-md-4">
                            <x-kartu-ruangan :ruangan="$r" />
                        </div>
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
