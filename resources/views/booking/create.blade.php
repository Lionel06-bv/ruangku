@extends('layouts.app')

@section('title', __('Ajukan peminjaman'))

@section('content')
    <header class="rk-kepala">
        <div class="container">
            <nav class="rk-remah" aria-label="breadcrumb">
                <a href="{{ route('ruangan.index') }}">{{ __('menu.ruangan') }}</a><i class="bi bi-chevron-right"></i><a href="{{ route('ruangan.show', $ruangan) }}">{{ $ruangan->kode }}</a><i class="bi bi-chevron-right"></i>{{ __('Pengajuan') }}
            </nav>
            <h1>{{ __('Formulir pengajuan peminjaman') }}</h1>
            <p class="rk-lead mb-0">{{ __('Pengajuan akan diperiksa admin. Status dapat dipantau di menu Peminjaman saya.') }}</p>
        </div>
    </header>

    <div class="container rk-isi">
        <div class="row g-4">
            <div class="col-lg-7">
                <form method="POST" action="{{ route('booking.store', $ruangan) }}" class="rk-panel" data-form-pinjam novalidate>
                    @csrf

                    <h2 class="rk-panel-judul mb-3">{{ __('Jadwal dan keperluan') }}</h2>

                    <div class="row g-3">
                        <div class="col-md-12">
                            <label for="tanggal" class="form-label">{{ __('Tanggal') }}</label>
                            <input type="date" id="tanggal" name="tanggal"
                                   value="{{ old('tanggal', request('tanggal', today()->toDateString())) }}"
                                   min="{{ today()->toDateString() }}" max="{{ today()->addDays(60)->toDateString() }}"
                                   class="form-control @error('tanggal') is-invalid @enderror" required>
                            @error('tanggal')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">{{ __('Tanggal dapat dipilih mulai hari ini sampai 60 hari ke depan.') }}</div>
                        </div>

                        <div class="col-6">
                            <label for="jam_mulai" class="form-label">{{ __('Jam mulai') }}</label>
                            <select id="jam_mulai" name="jam_mulai" class="form-select @error('jam_mulai') is-invalid @enderror" required>
                                <option value="">{{ __('Pilih') }}</option>
                                @foreach($slotMulai as $slot)
                                    <option value="{{ $slot }}" @selected(old('jam_mulai', request('jam_mulai')) === $slot)>{{ jam_rk($slot) }}</option>
                                @endforeach
                            </select>
                            @error('jam_mulai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-6">
                            <label for="jam_selesai" class="form-label">{{ __('Jam selesai') }}</label>
                            <select id="jam_selesai" name="jam_selesai" class="form-select @error('jam_selesai') is-invalid @enderror" required>
                                <option value="">{{ __('Pilih') }}</option>
                                @foreach($slotSelesai as $slot)
                                    <option value="{{ $slot }}" @selected(old('jam_selesai', request('jam_selesai')) === $slot)>{{ jam_rk($slot) }}</option>
                                @endforeach
                            </select>
                            @error('jam_selesai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <div class="rk-durasi" data-durasi
                                 data-label-jam="{{ __('jam') }}" data-label-menit="{{ __('menit') }}"
                                 data-label-kosong="{{ __('Durasi akan dihitung setelah jam mulai dan jam selesai dipilih.') }}">
                                <i class="bi bi-clock"></i>
                                <span>{{ __('Durasi akan dihitung setelah jam mulai dan jam selesai dipilih.') }}</span>
                            </div>
                        </div>

                        <div class="col-md-5">
                            <label for="jumlah_peserta" class="form-label">{{ __('Jumlah peserta') }}</label>
                            <div class="input-group has-validation">
                                <input type="number" id="jumlah_peserta" name="jumlah_peserta" min="1" max="{{ $ruangan->kapasitas }}"
                                       value="{{ old('jumlah_peserta') }}" class="form-control @error('jumlah_peserta') is-invalid @enderror" required>
                                <span class="input-group-text">{{ __('maks. :n', ['n' => $ruangan->kapasitas]) }}</span>
                                @error('jumlah_peserta')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-7">
                            <label for="keperluan" class="form-label">{{ __('Keperluan') }}</label>
                            <input type="text" id="keperluan" name="keperluan" maxlength="150" value="{{ old('keperluan') }}"
                                   class="form-control @error('keperluan') is-invalid @enderror"
                                   placeholder="{{ __('Contoh: rapat panitia pentas seni') }}" required>
                            @error('keperluan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-12">
                            <label for="keterangan" class="form-label">{{ __('Catatan untuk admin') }} <span class="rk-redup fw-normal">({{ __('opsional') }})</span></label>
                            <textarea id="keterangan" name="keterangan" rows="3" maxlength="500"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      placeholder="{{ __('Contoh: membutuhkan kursi tambahan') }}">{{ old('keterangan') }}</textarea>
                            @error('keterangan')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <hr class="rk-pemisah">

                    <div class="d-flex flex-wrap gap-2 align-items-center justify-content-between">
                        <p class="rk-kecil rk-redup mb-0" style="max-width: 24rem">{{ __('Peminjam bertanggung jawab atas kebersihan dan barang di dalam ruangan selama dipakai.') }}</p>
                        <div class="d-flex gap-2">
                            <a href="{{ route('ruangan.show', $ruangan) }}" class="btn btn-rk-lembut">{{ __('menu.tombol.batal') }}</a>
                            <button type="submit" class="btn btn-rk">{{ __('Kirim pengajuan') }}</button>
                        </div>
                    </div>
                </form>
            </div>

            <aside class="col-lg-5">
                <div class="rk-panel">
                    <div class="rk-ringkas-ruangan mb-3">
                        <x-ruangan-cover :ruangan="$ruangan" :tampil-kode="false" />
                        <div>
                            <span class="rk-plat">{{ $ruangan->kode }}</span>
                            <div class="fw-semibold mt-1">{{ $ruangan->nama }}</div>
                            <span class="rk-kecil rk-redup">{{ $ruangan->gedung->nama }}, {{ __('kapasitas :n orang', ['n' => $ruangan->kapasitas]) }}</span>
                        </div>
                    </div>

                    <h2 class="rk-panel-judul">{{ __('Jam yang sudah terisi') }}</h2>
                    <p class="rk-kecil rk-redup mb-2">{{ __('Peminjaman yang sudah disetujui untuk 7 hari ke depan.') }}</p>

                    <ul class="rk-jadwal-hari">
                        @foreach($jadwal as $tanggal => $daftar)
                            <li>
                                <span class="hari">
                                    {{ tanggal_rk($tanggal, 'l') }}
                                    <small>{{ tanggal_rk($tanggal, 'j F') }}</small>
                                </span>
                                <span>
                                    @forelse($daftar as $b)
                                        <span class="rk-slot">{{ $b->rentangJam() }}</span>
                                    @empty
                                        <span class="rk-slot-kosong">{{ __('Belum ada peminjaman') }}</span>
                                    @endforelse
                                </span>
                            </li>
                        @endforeach
                    </ul>

                    <hr class="rk-pemisah">
                    <p class="rk-kecil mb-0 rk-redup">{{ __('Jam operasional peminjaman: :buka sampai :tutup.', ['buka' => jam_rk('07:00'), 'tutup' => jam_rk('21:00')]) }}</p>
                </div>
            </aside>
        </div>
    </div>
@endsection
