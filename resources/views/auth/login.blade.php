@extends('layouts.app')

@section('title', __('menu.masuk'))
@section('tanpa_footer', true)

@section('content')
    <div class="rk-auth">
        <div class="rk-auth-kartu">
            <div class="rk-panel p-4">
                <h1>{{ __('Masuk') }}</h1>
                <p class="rk-redup mb-4">{{ __('Gunakan email dan kata sandi akun RuangKu Anda.') }}</p>

                <form method="POST" action="{{ route('login') }}" data-form-login novalidate>
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('Email') }}</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" autocomplete="email" autofocus required
                               class="form-control @error('email') is-invalid @enderror">
                        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('Kata sandi') }}</label>
                        <input id="password" type="password" name="password" autocomplete="current-password" required
                               class="form-control @error('password') is-invalid @enderror">
                        @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-check mb-3">
                        <input class="form-check-input" type="checkbox" name="remember" id="remember" @checked(old('remember'))>
                        <label class="form-check-label" for="remember">{{ __('Ingat saya') }}</label>
                    </div>

                    <button type="submit" class="btn btn-rk w-100">{{ __('Masuk') }}</button>
                </form>

                <p class="rk-kecil rk-redup mt-3 mb-0 text-center">{{ __('Belum punya akun?') }} <a href="{{ route('register') }}" class="rk-tautan">{{ __('Daftar') }}</a></p>
            </div>

            <div class="rk-akun-demo">
                <p class="fw-semibold mb-2">{{ __('Akun demo') }} <span class="rk-redup fw-normal">({{ __('kata sandi: password') }})</span></p>
                <table>
                    <tbody>
                        <tr><td><button type="button" data-isi-akun="admin@ruangku.test">admin@ruangku.test</button></td><td class="text-end rk-redup">{{ __('Admin') }}</td></tr>
                        <tr><td><button type="button" data-isi-akun="nadia@ruangku.test">nadia@ruangku.test</button></td><td class="text-end rk-redup">{{ __('label.tipe_peminjam.mahasiswa') }}</td></tr>
                        <tr><td><button type="button" data-isi-akun="raka@ruangku.test">raka@ruangku.test</button></td><td class="text-end rk-redup">{{ __('label.tipe_peminjam.organisasi') }}</td></tr>
                        <tr><td><button type="button" data-isi-akun="dimas@ruangku.test">dimas@ruangku.test</button></td><td class="text-end rk-redup">{{ __('Profil belum lengkap') }}</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
