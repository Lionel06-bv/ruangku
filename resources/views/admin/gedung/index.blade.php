@extends('layouts.admin')

@section('title', __('Kelola gedung'))
@section('admin_sub', __('Data gedung tempat ruangan berada.'))
@section('admin_judul', __('Kelola gedung'))

@section('admin_aksi')
    <a href="{{ route('admin.gedung.create') }}" class="btn btn-rk"><i class="bi bi-plus-lg me-1"></i>{{ __('Tambah gedung') }}</a>
@endsection

@section('admin_content')
    <div class="rk-tabel-wrap">
        <table class="rk-tabel">
            <thead>
                <tr>
                    <th>{{ __('Kode') }}</th>
                    <th>{{ __('Nama gedung') }}</th>
                    <th>{{ __('Deskripsi') }}</th>
                    <th class="text-end">{{ __('Lantai') }}</th>
                    <th class="text-end">{{ __('Ruangan') }}</th>
                    <th class="text-end">{{ __('Aksi') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($gedung as $g)
                    <tr>
                        <td><span class="rk-plat">{{ $g->kode }}</span></td>
                        <td class="fw-semibold">{{ $g->nama }}</td>
                        <td class="rk-redup rk-kecil" style="max-width: 28rem">{{ $g->deskripsi }}</td>
                        <td class="text-end">{{ $g->jumlah_lantai }}</td>
                        <td class="text-end">{{ $g->ruangans_count }}</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('admin.gedung.edit', $g) }}" class="btn btn-sm btn-rk-lembut" title="{{ __('menu.tombol.ubah') }}"><i class="bi bi-pencil-square"></i><span class="visually-hidden">{{ __('menu.tombol.ubah') }}</span></a>
                                <form method="POST" action="{{ route('admin.gedung.destroy', $g) }}" data-confirm="{{ __('Hapus :nama?', ['nama' => $g->nama]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-rk-bahaya" title="{{ __('menu.tombol.hapus') }}"><i class="bi bi-trash3"></i><span class="visually-hidden">{{ __('menu.tombol.hapus') }}</span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center rk-redup py-5">{{ __('Belum ada gedung.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
