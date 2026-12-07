@extends('layouts.admin')

@section('title', __('Kelola fasilitas'))
@section('admin_sub', __('Daftar fasilitas yang dapat dipasangkan ke ruangan.'))
@section('admin_judul', __('Kelola fasilitas'))

@section('admin_aksi')
    <a href="{{ route('admin.fasilitas.create') }}" class="btn btn-rk"><i class="bi bi-plus-lg me-1"></i>{{ __('Tambah fasilitas') }}</a>
@endsection

@section('admin_content')
    <div class="rk-tabel-wrap">
        <table class="rk-tabel">
            <thead>
                <tr>
                    <th style="width: 72px">{{ __('Ikon') }}</th>
                    <th>{{ __('Nama fasilitas') }}</th>
                    <th class="text-end">{{ __('Dipakai di') }}</th>
                    <th class="text-end">{{ __('Aksi') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($fasilitas as $f)
                    <tr>
                        <td><span class="rk-ikon-fasilitas p-0 m-0"><span><i class="bi bi-{{ $f->ikon }}"></i></span></span></td>
                        <td class="fw-semibold">{{ $f->nama }}</td>
                        <td class="text-end">{{ trans_choice('{0} belum ada ruangan|[1,*] :n ruangan', $f->ruangans_count, ['n' => $f->ruangans_count]) }}</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('admin.fasilitas.edit', $f) }}" class="btn btn-sm btn-rk-lembut" title="{{ __('menu.tombol.ubah') }}"><i class="bi bi-pencil-square"></i><span class="visually-hidden">{{ __('menu.tombol.ubah') }}</span></a>
                                <form method="POST" action="{{ route('admin.fasilitas.destroy', $f) }}" data-confirm="{{ __('Hapus :nama? Fasilitas ini juga akan dilepas dari semua ruangan.', ['nama' => $f->nama]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-rk-bahaya" title="{{ __('menu.tombol.hapus') }}"><i class="bi bi-trash3"></i><span class="visually-hidden">{{ __('menu.tombol.hapus') }}</span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center rk-redup py-5">{{ __('Belum ada fasilitas.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
