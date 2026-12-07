@extends('layouts.app')

@section('title', __('Terjadi kesalahan pada server'))

@section('content')
    <div class="container rk-error">
        <div>
            <div class="angka">500</div>
            <h1 class="h2 mt-3">{{ __('Terjadi kesalahan pada server') }}</h1>
            <p class="rk-redup mx-auto" style="max-width: 28rem">{{ __('Muat ulang halaman beberapa saat lagi.') }}</p>
            <div class="d-flex gap-2 justify-content-center mt-4 flex-wrap">
                <a href="{{ route('home') }}" class="btn btn-rk">{{ __('Ke beranda') }}</a>
                <a href="{{ route('ruangan.index') }}" class="btn btn-rk-garis">{{ __('Lihat ruangan') }}</a>
            </div>
        </div>
    </div>
@endsection
