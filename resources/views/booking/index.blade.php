@extends('layouts.app')

@section('title', __('menu.booking_saya'))

@section('content')
    <header class="rk-kepala">
        <div class="container d-flex justify-content-between align-items-end flex-wrap gap-3">
            <div>
                <h1>{{ __('menu.booking_saya') }}</h1>
                <p class="rk-lead mb-0">{{ __('Daftar pengajuan peminjaman ruangan atas nama Anda beserta statusnya.') }}</p>
            </div>
            <a href="{{ route('home') }}" class="btn btn-rk"><i class="bi bi-plus-lg me-1"></i>{{ __('Pengajuan baru') }}</a>
        </div>
    </header>

    <div class="container rk-isi">
        <dl class="rk-ringkasan">
            <div>
                <dt>{{ __('Total pengajuan') }}</dt>
                <dd>{{ $ringkasan['total'] }}</dd>
            </div>
            <div>
                <dt>{{ __('Menunggu persetujuan') }}</dt>
                <dd>{{ $ringkasan['menunggu'] }}</dd>
            </div>
            <div>
                <dt>{{ __('Jadwal mendatang') }}</dt>
                <dd>{{ $ringkasan['akan_datang'] }}</dd>
            </div>
            <div>
                <dt>{{ __('Total durasi disetujui') }}</dt>
                <dd class="fs-6 pt-1">{{ durasi_rk($ringkasan['total_menit']) }}</dd>
            </div>
        </dl>

        <nav class="rk-tab" aria-label="{{ __('Saring status') }}">
            <a href="{{ route('booking.index') }}" class="{{ $statusAktif ? '' : 'aktif' }}">{{ __('label.status.semua') }}<small>{{ $ringkasan['total'] }}</small></a>
            @foreach(\App\Models\Booking::STATUS as $s)
                <a href="{{ route('booking.index', ['status' => $s]) }}" class="{{ $statusAktif === $s ? 'aktif' : '' }}">
                    {{ __('label.status.' . $s) }}<small>{{ $hitungStatus[$s] ?? 0 }}</small>
                </a>
            @endforeach
        </nav>

        @if($mendatang->isEmpty() && $riwayat->isEmpty())
            <div class="rk-kosong">
                <i class="bi bi-calendar2-check"></i>
                <h3>{{ $statusAktif ? __('Tidak ada pengajuan dengan status ini') : __('Belum ada pengajuan') }}</h3>
                <p>{{ __('Pengajuan yang Anda kirim akan tampil di halaman ini.') }}</p>
                <a href="{{ route('home') }}" class="btn btn-rk mt-1">{{ __('menu.ketersediaan') }}</a>
            </div>
        @endif

        @if($mendatang->isNotEmpty())
            <h2 class="mb-2">{{ __('Jadwal mendatang') }}</h2>
            @foreach($mendatang as $b)
                @include('booking._tiket')
            @endforeach
        @endif

        @if($riwayat->isNotEmpty())
            <h2 class="mb-2 {{ $mendatang->isNotEmpty() ? 'mt-4' : '' }}">{{ __('Riwayat') }}</h2>
            @foreach($riwayat as $b)
                @include('booking._tiket')
            @endforeach
        @endif
    </div>
@endsection
