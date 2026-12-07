@extends('layouts.admin')

@section('title', __('Kelola ruangan'))
@section('admin_sub', __('Tambah, ubah, atau arsipkan ruangan yang bisa dipinjam.'))
@section('admin_judul', __('Kelola ruangan'))

@section('admin_aksi')
    <a href="{{ route('admin.ruangan.arsip') }}" class="btn btn-rk-lembut"><i class="bi bi-archive me-1"></i>{{ __('menu.admin.arsip') }} ({{ $jumlahArsip }})</a>
    <a href="{{ route('admin.ruangan.create') }}" class="btn btn-rk"><i class="bi bi-plus-lg me-1"></i>{{ __('Tambah ruangan') }}</a>
@endsection

@section('admin_content')
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-5">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('Cari nama atau kode ruangan') }}" aria-label="{{ __('Cari') }}">
        </div>
        <div class="col-md-4">
            <select name="gedung" class="form-select" aria-label="{{ __('Gedung') }}">
                <option value="">{{ __('Semua gedung') }}</option>
                @foreach($daftarGedung as $g)
                    <option value="{{ $g->id }}" @selected(request('gedung') == $g->id)>{{ $g->nama }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2">
            <button class="btn btn-rk flex-fill">{{ __('menu.tombol.cari') }}</button>
            @if(request()->hasAny(['q', 'gedung']))
                <a href="{{ route('admin.ruangan.index') }}" class="btn btn-rk-lembut" title="{{ __('menu.tombol.reset') }}"><i class="bi bi-x-lg"></i></a>
            @endif
        </div>
    </form>

    <div class="rk-tabel-wrap">
        <table class="rk-tabel">
            <thead>
                <tr>
                    <th>{{ __('Kode') }}</th>
                    <th>{{ __('Nama ruangan') }}</th>
                    <th>{{ __('Gedung') }}</th>
                    <th>{{ __('Tipe') }}</th>
                    <th class="text-end">{{ __('Kapasitas') }}</th>
                    <th class="text-end">{{ __('Fasilitas') }}</th>
                    <th class="text-end">{{ __('Dipinjam') }}</th>
                    <th class="text-end">{{ __('Aksi') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ruangan as $r)
                    <tr>
                        <td><span class="rk-plat">{{ $r->kode }}</span></td>
                        <td>
                            <a href="{{ route('ruangan.show', $r) }}" class="fw-semibold text-decoration-none" style="color: var(--rk-teks)">{{ $r->nama }}</a>
                            @if($r->foto)<i class="bi bi-image ms-1 rk-redup" title="{{ __('Punya foto') }}"></i>@endif
                        </td>
                        <td class="text-nowrap">{{ $r->gedung->nama }}, {{ __('lt. :n', ['n' => $r->lantai]) }}</td>
                        <td>{{ $r->labelTipe() }}</td>
                        <td class="text-end">{{ $r->kapasitas }}</td>
                        <td class="text-end">{{ $r->fasilitas_count }}</td>
                        <td class="text-end">{{ $r->dipakai_count }}&times;</td>
                        <td>
                            <div class="aksi">
                                <a href="{{ route('admin.ruangan.edit', $r) }}" class="btn btn-sm btn-rk-lembut" title="{{ __('menu.tombol.ubah') }}"><i class="bi bi-pencil-square"></i><span class="visually-hidden">{{ __('menu.tombol.ubah') }}</span></a>
                                <form method="POST" action="{{ route('admin.ruangan.destroy', $r) }}" data-confirm="{{ __('Arsipkan :nama? Ruangan tidak bisa dipinjam lagi, tapi riwayatnya tetap tersimpan dan bisa dipulihkan.', ['nama' => $r->nama]) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-rk-bahaya" title="{{ __('Arsipkan') }}"><i class="bi bi-archive"></i><span class="visually-hidden">{{ __('Arsipkan') }}</span></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center rk-redup py-5">{{ __('Tidak ada ruangan yang cocok.') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $ruangan->links() }}
@endsection
