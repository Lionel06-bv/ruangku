<footer class="rk-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <a class="rk-logo mb-2" href="{{ route('home') }}">
                    <img src="{{ asset('img/logo-mark.svg') }}" alt="" width="32" height="32">
                    <span>RuangKu<small>{{ __('Peminjaman Ruangan') }}</small></span>
                </a>
                <p class="mb-0 mt-2" style="max-width: 26rem">{{ __('menu.footer.tagline') }}</p>
            </div>
            <div class="col-6 col-lg-3">
                <h2>{{ __('menu.footer.jelajah') }}</h2>
                <ul>
                    <li><a href="{{ route('home') }}">{{ __('menu.ketersediaan') }}</a></li>
                    <li><a href="{{ route('ruangan.index') }}">{{ __('menu.ruangan') }}</a></li>
                    <li><a href="{{ route('home') }}#ketentuan">{{ __('menu.ketentuan') }}</a></li>
                    @auth
                        <li><a href="{{ route('booking.index') }}">{{ __('menu.booking_saya') }}</a></li>
                    @endauth
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h2>{{ __('menu.footer.bantuan') }}</h2>
                <p class="mb-2">{{ __('menu.footer.jam_layanan') }}</p>
                <a href="mailto:halo@ruangku.test"><i class="bi bi-envelope me-1"></i>halo@ruangku.test</a>
            </div>
        </div>
        <div class="rk-footer-bawah">
            <span>&copy; {{ now()->year }} RuangKu</span>
            <span>{{ __('menu.footer.hak_cipta') }}</span>
        </div>
    </div>
</footer>
