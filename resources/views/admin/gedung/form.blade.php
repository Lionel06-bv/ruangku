@extends('layouts.admin')

@section('title', $gedung->exists ? __('Ubah gedung') : __('Tambah gedung'))
@section('admin_sub', $gedung->exists ? __('Ubah data gedung') : __('Gedung baru bisa langsung dipakai untuk ruangan.'))
@section('admin_judul', $gedung->exists ? $gedung->nama : __('Tambah gedung'))

@section('admin_content')
    <div class="row">
        <div class="col-lg-8">
            <form method="POST" action="{{ $gedung->exists ? route('admin.gedung.update', $gedung) : route('admin.gedung.store') }}" class="rk-panel" novalidate>
                @csrf
                @if($gedung->exists)
                    @method('PUT')
                @endif

                <div class="row g-3">
                    <div class="col-sm-3">
                        <label for="kode" class="form-label">{{ __('Kode') }}</label>
                        <input type="text" id="kode" name="kode" maxlength="5" value="{{ old('kode', $gedung->kode) }}" class="form-control text-uppercase @error('kode') is-invalid @enderror" placeholder="E" required>
                        @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-6">
                        <label for="nama" class="form-label">{{ __('Nama gedung') }}</label>
                        <input type="text" id="nama" name="nama" value="{{ old('nama', $gedung->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                        @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-sm-3">
                        <label for="jumlah_lantai" class="form-label">{{ __('Jumlah lantai') }}</label>
                        <input type="number" id="jumlah_lantai" name="jumlah_lantai" min="1" max="50" value="{{ old('jumlah_lantai', $gedung->jumlah_lantai) }}" class="form-control @error('jumlah_lantai') is-invalid @enderror" required>
                        @error('jumlah_lantai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="col-12">
                        <label for="deskripsi" class="form-label">{{ __('Deskripsi') }}</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="500" class="form-control @error('deskripsi') is-invalid @enderror">{{ old('deskripsi', $gedung->deskripsi) }}</textarea>
                        @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>

                <hr class="rk-pemisah">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('admin.gedung.index') }}" class="btn btn-rk-lembut">{{ __('menu.tombol.batal') }}</a>
                    <button type="submit" class="btn btn-rk">{{ $gedung->exists ? __('menu.tombol.simpan_perubahan') : __('Tambah gedung') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
