@extends('layouts.app')

@section('title', __('menu.profil'))

@section('content')
    @php
        $ikonTipe = ['mahasiswa' => 'mortarboard', 'organisasi' => 'people', 'dosen' => 'person-video3', 'aslab' => 'pc-display'];
        $tipeTerpilih = old('tipe_peminjam', $profile->tipe_peminjam);
    @endphp

    <header class="rk-kepala">
        <div class="container">
            <h1>{{ __('Profil peminjam') }}</h1>
            <p class="rk-lead mb-0">{{ __('Data berikut ditampilkan kepada admin saat memeriksa pengajuan peminjaman.') }}</p>
        </div>
    </header>

    <div class="container rk-isi">
        <div class="row g-4 align-items-start">
            <div class="col-lg-8">
                <form method="POST" action="{{ route('profil.update') }}" class="rk-panel" novalidate>
                    @csrf
                    @method('PUT')

                    <h2 class="rk-panel-judul mb-3">{{ __('Data peminjam') }}</h2>

                    <div class="row g-3">
                        <div class="col-md-7">
                            <label for="name" class="form-label">{{ __('Nama lengkap') }}</label>
                            <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" class="form-control @error('name') is-invalid @enderror" required>
                            @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5">
                            <label for="email" class="form-label">{{ __('Email') }}</label>
                            <input type="email" id="email" value="{{ $user->email }}" class="form-control" disabled>
                        </div>

                        <div class="col-12">
                            <fieldset>
                                <legend class="form-label fs-6">{{ __('Tipe peminjam') }}</legend>
                                <div class="rk-pilihan-tipe @error('tipe_peminjam') is-invalid-grup @enderror">
                                    @foreach(\App\Models\Profile::TIPE as $tipe)
                                        <label>
                                            <input type="radio" name="tipe_peminjam" value="{{ $tipe }}" @checked($tipeTerpilih === $tipe) required>
                                            <span><i class="bi bi-{{ $ikonTipe[$tipe] }}"></i>{{ __('label.tipe_peminjam.' . $tipe) }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('tipe_peminjam')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                            </fieldset>
                        </div>

                        <div class="col-12" data-kolom-organisasi @if($tipeTerpilih !== 'organisasi') hidden @endif>
                            <label for="nama_organisasi" class="form-label">{{ __('Nama organisasi') }}</label>
                            <input type="text" id="nama_organisasi" name="nama_organisasi" value="{{ old('nama_organisasi', $profile->nama_organisasi) }}"
                                   class="form-control @error('nama_organisasi') is-invalid @enderror" placeholder="{{ __('Contoh: UKM Paduan Suara') }}">
                            @error('nama_organisasi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-6">
                            <label for="nomor_induk" class="form-label">{{ __('Nomor induk') }}</label>
                            <input type="text" id="nomor_induk" name="nomor_induk" value="{{ old('nomor_induk', $profile->nomor_induk) }}"
                                   class="form-control @error('nomor_induk') is-invalid @enderror" required>
                            @error('nomor_induk')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="form-text">{{ __('NIM untuk mahasiswa, nomor pegawai untuk dosen dan staf.') }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="no_hp" class="form-label">{{ __('Nomor HP') }}</label>
                            <input type="tel" id="no_hp" name="no_hp" value="{{ old('no_hp', $profile->no_hp) }}"
                                   class="form-control @error('no_hp') is-invalid @enderror" placeholder="081234567890" required>
                            @error('no_hp')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @else
                                <div class="form-text">{{ __('Dipakai admin untuk menghubungi peminjam bila diperlukan.') }}</div>
                            @enderror
                        </div>
                    </div>

                    <hr class="rk-pemisah">

                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-rk">{{ __('Simpan profil') }}</button>
                    </div>
                </form>
            </div>

            <aside class="col-lg-4">
                <div class="rk-panel rk-kartu-profil">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="rk-avatar" aria-hidden="true">{{ $user->inisial() }}</span>
                        <div class="text-truncate">
                            <div class="fw-semibold">{{ $user->name }}</div>
                            <div class="rk-kecil rk-redup text-truncate">{{ $user->email }}</div>
                        </div>
                    </div>
                    <dl>
                        <div>
                            <dt>{{ __('Peran') }}</dt>
                            <dd>{{ $user->isAdmin() ? __('Admin') : __('Peminjam') }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('Tipe peminjam') }}</dt>
                            <dd>{{ $profile->labelTipe() }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('Jumlah pengajuan') }}</dt>
                            <dd>{{ $jumlahBooking }}</dd>
                        </div>
                        <div>
                            <dt>{{ __('Status profil') }}</dt>
                            <dd>
                                @if($user->profilLengkap())
                                    <span class="rk-status disetujui">{{ __('Lengkap') }}</span>
                                @else
                                    <span class="rk-status menunggu">{{ __('Belum lengkap') }}</span>
                                @endif
                            </dd>
                        </div>
                    </dl>
                </div>
            </aside>
        </div>
    </div>
@endsection
