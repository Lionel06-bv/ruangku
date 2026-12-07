@extends('layouts.app')

@section('content')
    @php
        $parameterCek = ['tanggal' => $tanggal, 'jam_mulai' => $mulai, 'jam_selesai' => $selesai];
        $parameterFilter = array_filter([
            'gedung' => $input['gedung'] ?? null,
            'tipe' => $input['tipe'] ?? null,
            'kapasitas' => $input['kapasitas'] ?? null,
        ]);
        $hanyaTersedia = !empty($input['tersedia']);
    @endphp

    <section class="rk-portal">
        <div class="container">
            <h1>{{ __('Peminjaman Ruangan') }}</h1>
            <p class="rk-lead mb-0">{{ __('Cek ruangan yang kosong pada tanggal dan jam yang dibutuhkan, lalu ajukan peminjaman secara online. Pengajuan diproses admin pada hari kerja.') }}</p>

            <form method="GET" action="{{ route('home') }}" class="rk-cari" aria-label="{{ __('Cek ketersediaan ruangan') }}">
                <div class="rk-cari-tanggal">
                    <label for="cari-tanggal" class="form-label">{{ __('Tanggal') }}</label>
                    <input type="date" id="cari-tanggal" name="tanggal" value="{{ $tanggal }}" min="{{ today()->toDateString() }}" class="form-control" required>
                </div>
                <div>
                    <label for="cari-mulai" class="form-label">{{ __('Jam mulai') }}</label>
                    <select id="cari-mulai" name="jam_mulai" class="form-select" required>
                        @foreach($slotMulai as $slot)
                            <option value="{{ $slot }}" @selected($slot === $mulai)>{{ jam_rk($slot) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="cari-selesai" class="form-label">{{ __('Jam selesai') }}</label>
                    <select id="cari-selesai" name="jam_selesai" class="form-select" required>
                        @foreach($slotSelesai as $slot)
                            <option value="{{ $slot }}" @selected($slot === $selesai)>{{ jam_rk($slot) }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="cari-gedung" class="form-label">{{ __('Gedung') }}</label>
                    <select id="cari-gedung" name="gedung" class="form-select">
                        <option value="">{{ __('Semua gedung') }}</option>
                        @foreach($daftarGedung as $g)
                            <option value="{{ $g->id }}" @selected(($input['gedung'] ?? null) == $g->id)>{{ $g->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="cari-kapasitas" class="form-label">{{ __('Peserta minimal') }}</label>
                    <input type="number" id="cari-kapasitas" name="kapasitas" min="1" max="1000" value="{{ $input['kapasitas'] ?? '' }}" class="form-control" placeholder="0">
                </div>
                <div>
                    <label for="cari-tipe" class="form-label">{{ __('Tipe ruangan') }}</label>
                    <select id="cari-tipe" name="tipe" class="form-select">
                        <option value="">{{ __('Semua tipe') }}</option>
                        @foreach(\App\Models\Ruangan::TIPE as $tipe)
                            <option value="{{ $tipe }}" @selected(($input['tipe'] ?? null) === $tipe)>{{ __('label.tipe_ruangan.' . $tipe) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="rk-cari-tombol">
                    @if($hanyaTersedia)
                        <input type="hidden" name="tersedia" value="1">
                    @endif
                    <button type="submit" class="btn btn-rk"><i class="bi bi-search me-1"></i>{{ __('Cek ketersediaan') }}</button>
                </div>
            </form>

            @if($filterSalah)
                <p class="rk-kecil mt-2 mb-0" style="color: var(--rk-merah)">{{ __('Isian pencarian tidak valid. Jam selesai harus setelah jam mulai dan tanggal tidak boleh lewat. Yang ditampilkan adalah status saat ini.') }}</p>
            @endif
        </div>
    </section>

    <section class="rk-isi">
        <div class="container">
            <div class="rk-hasil-kepala">
                <div>
                    <h2>{{ $saatIni ? __('Status ruangan saat ini') : __('Hasil pengecekan') }}</h2>
                    <p class="rk-redup rk-kecil">
                        {{ tanggal_rk($tanggal) }}, {{ __('pukul :mulai sampai :selesai', ['mulai' => jam_rk($mulai), 'selesai' => jam_rk($selesai)]) }}.
                        {{ __('Data per :jam.', ['jam' => jam_rk(now()->format('H:i'))]) }}
                    </p>
                </div>
                <div class="d-flex align-items-center gap-3 flex-wrap">
                    <div class="rk-hitung">
                        <span class="rk-status tersedia">{{ __(':n tersedia', ['n' => $jumlahTersedia]) }}</span>
                        <span class="rk-status terpakai">{{ __(':n terpakai', ['n' => $jumlahRuangan - $jumlahTersedia]) }}</span>
                    </div>
                    <div class="form-check form-switch mb-0">
                        <input class="form-check-input" type="checkbox" role="switch" id="hanyaTersedia" @checked($hanyaTersedia)
                               data-href-on="{{ route('home', [...$parameterCek, ...$parameterFilter, 'tersedia' => 1]) }}"
                               data-href-off="{{ route('home', [...$parameterCek, ...$parameterFilter]) }}"
                               onchange="window.location = this.checked ? this.dataset.hrefOn : this.dataset.hrefOff">
                        <label class="form-check-label rk-kecil" for="hanyaTersedia">{{ __('Hanya yang tersedia') }}</label>
                    </div>
                </div>
            </div>

            @if($hasil->isEmpty())
                <div class="rk-kosong">
                    <i class="bi bi-door-closed"></i>
                    <h3>{{ __('Tidak ada ruangan yang sesuai') }}</h3>
                    <p>{{ __('Ubah gedung, tipe, atau jumlah peserta, atau pilih jam lain.') }}</p>
                    <a href="{{ route('home') }}" class="btn btn-rk-lembut mt-1">{{ __('Kembali ke status saat ini') }}</a>
                </div>
            @else
                <div class="rk-daftar" role="list">
                    <div class="rk-daftar-kepala" aria-hidden="true">
                        <span>{{ __('Ruangan') }}</span>
                        <span>{{ __('Tipe') }}</span>
                        <span>{{ __('Kapasitas') }}</span>
                        <span>{{ __('Fasilitas') }}</span>
                        <span>{{ __('Status pada jam tersebut') }}</span>
                        <span></span>
                    </div>

                    @foreach($hasil as ['ruangan' => $r, 'bentrok' => $bentrok])
                        @php $tersedia = $bentrok->isEmpty(); @endphp
                        <div class="rk-baris-cek {{ $tersedia ? '' : 'terpakai' }}" role="listitem">
                            <div class="nama">
                                <x-ruangan-cover :ruangan="$r" :tampil-kode="false" />
                                <div class="text-truncate">
                                    <span class="rk-plat me-1">{{ $r->kode }}</span>
                                    <a href="{{ route('ruangan.show', $r) }}">{{ $r->nama }}</a>
                                    <small>{{ $r->gedung->nama }}, {{ __('lantai :n', ['n' => $r->lantai]) }}<span class="rk-label-hp">, {{ __(':n orang', ['n' => $r->kapasitas]) }}</span></small>
                                </div>
                            </div>
                            <div class="kolom-info">{{ $r->labelTipe() }}</div>
                            <div class="kolom-info rk-angka">{{ __(':n orang', ['n' => $r->kapasitas]) }}</div>
                            <div class="kolom-info">
                                <div class="rk-ikon-fasilitas">
                                    @foreach($r->fasilitas->take(4) as $f)
                                        <span title="{{ $f->nama }}"><i class="bi bi-{{ $f->ikon }}" aria-hidden="true"></i><span class="visually-hidden">{{ $f->nama }}</span></span>
                                    @endforeach
                                    @if($r->fasilitas->count() > 4)
                                        <span class="lebih" title="{{ $r->fasilitas->skip(4)->pluck('nama')->join(', ') }}">+{{ $r->fasilitas->count() - 4 }}</span>
                                    @endif
                                </div>
                            </div>
                            <div class="status">
                                @if($tersedia)
                                    <x-status status="tersedia" />
                                @else
                                    <x-status status="terpakai" />
                                    <small>{{ __('Dipakai pukul :jam', ['jam' => $bentrok->map->rentangJam()->join(', ')]) }}</small>
                                @endif
                            </div>
                            <div class="aksi">
                                @if($tersedia)
                                    <a href="{{ route('booking.create', [$r, ...$parameterCek]) }}" class="btn btn-sm btn-rk">{{ __('Ajukan') }}</a>
                                @else
                                    <a href="{{ route('ruangan.show', $r) }}" class="btn btn-sm btn-rk-lembut">{{ __('Lihat jadwal') }}</a>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

            <div class="row g-3 rk-info" id="ketentuan">
                <div class="col-lg-6">
                    <div class="rk-panel h-100">
                        <h2>{{ __('Ketentuan peminjaman') }}</h2>
                        <ul>
                            <li>{{ __('Ruangan dapat dipinjam setiap hari pukul :buka sampai :tutup.', ['buka' => jam_rk('07:00'), 'tutup' => jam_rk('21:00')]) }}</li>
                            <li>{{ __('Pengajuan dapat dibuat untuk tanggal hari ini sampai 60 hari ke depan.') }}</li>
                            <li>{{ __('Jumlah peserta tidak boleh melebihi kapasitas ruangan.') }}</li>
                            <li>{{ __('Pengajuan diproses admin pada hari kerja pukul 08.00 sampai 16.00.') }}</li>
                            <li>{{ __('Peminjam dapat membatalkan sendiri sebelum jadwal dimulai.') }}</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="rk-panel h-100">
                        <h2>{{ __('Alur pengajuan') }}</h2>
                        <ol>
                            <li>{{ __('Masuk atau daftar akun.') }}</li>
                            <li>{{ __('Lengkapi profil peminjam: nomor induk, tipe peminjam, dan nomor HP.') }}</li>
                            <li>{{ __('Pilih ruangan yang tersedia, lalu isi formulir pengajuan.') }}</li>
                            <li>{{ __('Pantau status pengajuan di menu Peminjaman saya.') }}</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
