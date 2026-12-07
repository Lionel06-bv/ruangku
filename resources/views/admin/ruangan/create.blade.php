@extends('layouts.admin')

@section('title', __('Tambah ruangan'))
@section('admin_sub', __('Ruangan baru langsung muncul di katalog setelah disimpan.'))
@section('admin_judul', __('Tambah ruangan'))

@section('admin_content')
    <form method="POST" action="{{ route('admin.ruangan.store') }}" enctype="multipart/form-data" novalidate>
        @csrf
        @include('admin.ruangan._form')
    </form>
@endsection
