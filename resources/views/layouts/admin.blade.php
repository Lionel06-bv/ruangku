@extends('layouts.app')

@section('body_class', 'halaman-admin')

@section('content')
    <div class="container pb-5">
        <div class="rk-admin-kepala">
            <div>
                <p class="rk-redup mb-2">@yield('admin_sub')</p>
                <h1>@yield('admin_judul')</h1>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                @yield('admin_aksi')
            </div>
        </div>

        @include('partials.admin-nav')

        @yield('admin_content')
    </div>
@endsection
