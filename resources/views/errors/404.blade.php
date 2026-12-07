@extends('layouts.app')

@section('title', __('Halaman tidak ditemukan'))

@section('content')
    <div class="container rk-error">
        <div>
            <div class="angka">404</div>
            <h1 class="h2 mt-3">{{ __('Halaman tidak ditemukan') }}</h1>
            <p class="rk-redup mx-auto" style="max-width: 28rem">{{ __('Alamat yang dibuka tidak tersedia atau ruangan sudah diarsipkan.') }}</p>
            <div class="d-flex gap-2 justify-content-center mt-4 flex-wrap">
                <a href="{{ route('home') }}" class="btn btn-rk">{{ __('Ke beranda') }}</a>
                <a href="{{ route('ruangan.index') }}" class="btn btn-rk-garis">{{ __('Lihat ruangan') }}</a>
            </div>
        </div>
    </div>
@endsection
