@extends('layouts.admin')

@section('title', $fasilitas->exists ? __('Ubah fasilitas') : __('Tambah fasilitas'))
@section('admin_sub', __('Fasilitas muncul sebagai filter di katalog ruangan.'))
@section('admin_judul', $fasilitas->exists ? $fasilitas->nama : __('Tambah fasilitas'))

@section('admin_content')
    @php $ikonTerpilih = old('ikon', $fasilitas->ikon ?? 'check2-circle'); @endphp

    <div class="row">
        <div class="col-lg-8">
            <form method="POST" action="{{ $fasilitas->exists ? route('admin.fasilitas.update', $fasilitas) : route('admin.fasilitas.store') }}" class="rk-panel" novalidate>
                @csrf
                @if($fasilitas->exists)
                    @method('PUT')
                @endif

                <div class="mb-4">
                    <label for="nama" class="form-label">{{ __('Nama fasilitas') }}</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $fasilitas->nama) }}" class="form-control @error('nama') is-invalid @enderror" placeholder="{{ __('Contoh: Printer') }}" required>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <fieldset>
                    <legend class="form-label fs-6">{{ __('Pilih ikon') }}</legend>
                    <div class="rk-ikon-pilih">
                        @foreach($daftarIkon as $ikon)
                            <label title="{{ $ikon }}">
                                <input type="radio" name="ikon" value="{{ $ikon }}" @checked($ikonTerpilih === $ikon)>
                                <span><i class="bi bi-{{ $ikon }}"></i><span class="visually-hidden">{{ $ikon }}</span></span>
                            </label>
                        @endforeach
                    </div>
                    @error('ikon')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </fieldset>

                <hr class="rk-pemisah">
                <div class="d-flex gap-2 justify-content-end">
                    <a href="{{ route('admin.fasilitas.index') }}" class="btn btn-rk-lembut">{{ __('menu.tombol.batal') }}</a>
                    <button type="submit" class="btn btn-rk">{{ $fasilitas->exists ? __('menu.tombol.simpan_perubahan') : __('Tambah fasilitas') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection
