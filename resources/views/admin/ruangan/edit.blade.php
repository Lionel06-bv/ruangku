@extends('layouts.admin')

@section('title', __('Ubah ruangan'))
@section('admin_sub', $ruangan->kode)
@section('admin_judul', $ruangan->nama)

@section('admin_content')
    <form method="POST" action="{{ route('admin.ruangan.update', $ruangan) }}" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')
        @include('admin.ruangan._form')
    </form>
@endsection
