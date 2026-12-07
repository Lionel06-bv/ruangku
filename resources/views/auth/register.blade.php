@extends('layouts.app')

@section('title', __('menu.daftar'))
@section('tanpa_footer', true)

@section('content')
    <div class="rk-auth">
        <div class="rk-auth-kartu">
            <div class="rk-panel p-4">
                <h1>{{ __('Daftar akun') }}</h1>
                <p class="rk-redup mb-4">{{ __('Setelah akun dibuat, lengkapi profil peminjam agar dapat mengajukan peminjaman.') }}</p>

                <form method="POST" action="{{ route('register') }}" novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label">{{ __('Nama lengkap') }}</label>
                        <input id="name" type="text" name="name" value="{{ old('name') }}" autocomplete="name" autofocus required
                               class="form-control @error('name') is-invalid @enderror">
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('Email') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('Kata sandi') }}</label>
                        <input id="password" type="password" name="password" autocomplete="new-password" required
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @else
                            <div class="form-text">{{ __('Minimal 8 karakter.') }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="password-confirm" class="form-label">{{ __('Ulangi kata sandi') }}</label>
                        <input id="password-confirm" type="password" name="password_confirmation" autocomplete="new-password" required class="form-control">
                    </div>

                    <button type="submit" class="btn btn-rk w-100">{{ __('Daftar') }}</button>
                </form>

                <p class="rk-kecil rk-redup mt-3 mb-0 text-center">{{ __('Sudah punya akun?') }} <a href="{{ route('login') }}" class="rk-tautan">{{ __('Masuk') }}</a></p>
            </div>
        </div>
    </div>
@endsection
