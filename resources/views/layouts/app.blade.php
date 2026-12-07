<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @hasSection('title')
            @yield('title') | RuangKu
        @else
            RuangKu: {{ __('Peminjaman Ruangan') }}
        @endif
    </title>
    <meta name="description" content="{{ __('Lihat ruangan kampus yang tersedia, ajukan peminjaman, dan pantau statusnya dari satu tempat.') }}">
    <meta name="theme-color" content="#FFFFFF">

    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="preload" href="{{ asset('vendor/fonts/public-sans-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>

    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ruangku.css') }}">
    @stack('head')
</head>
<body class="@yield('body_class')">
    <a class="rk-skip" href="#isi">{{ __('Lewati ke konten') }}</a>

    @include('partials.navbar')
    @include('partials.flash')

    <main id="isi">
        @yield('content')
    </main>

    @unless(View::hasSection('tanpa_footer'))
        @include('partials.footer')
    @endunless

    <script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('js/ruangku.js') }}"></script>
    @stack('scripts')
</body>
</html>
