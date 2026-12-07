@extends('layouts.admin')

@section('title', __('menu.admin.arsip'))
@section('admin_sub', __('Ruangan di sini memakai soft delete: tidak tampil di katalog, tapi datanya masih ada.'))
@section('admin_judul', __('menu.admin.arsip'))

@section('admin_aksi')
    <a href="{{ route('admin.ruangan.index') }}" class="btn btn-rk-lembut"><i class="bi bi-chevron-left me-1"></i>{{ __('Kembali ke ruangan aktif') }}</a>
@endsection

@section('admin_content')
    @if($ruangan->isEmpty())
        <div class="rk-kosong">
            <i class="bi bi-archive"></i>
            <h3>{{ __('Arsip kosong') }}</h3>
            <p>{{ __('Ruangan yang diarsipkan akan muncul di sini dan bisa diaktifkan kembali kapan saja.') }}</p>
        </div>
    @else
        <div class="rk-tabel-wrap">
            <table class="rk-tabel">
                <thead>
                    <tr>
                        <th>{{ __('Kode') }}</th>
                        <th>{{ __('Nama ruangan') }}</th>
                        <th>{{ __('Gedung') }}</th>
                        <th>{{ __('Diarsipkan') }}</th>
                        <th class="text-end">{{ __('Aksi') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($ruangan as $r)
                        <tr>
                            <td><span class="rk-plat">{{ $r->kode }}</span></td>
                            <td class="fw-semibold">{{ $r->nama }}</td>
                            <td>{{ $r->gedung->nama }}</td>
                            <td>{{ tanggal_rk($r->deleted_at, 'j F Y') }}</td>
                            <td>
                                <div class="aksi">
                                    <form method="POST" action="{{ route('admin.ruangan.restore', $r->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-rk-garis"><i class="bi bi-arrow-counterclockwise me-1"></i>{{ __('Pulihkan') }}</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
