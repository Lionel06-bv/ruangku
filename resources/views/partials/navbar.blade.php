<header class="rk-nav">
    <nav class="navbar navbar-expand-lg" aria-label="{{ __('Navigasi utama') }}">
        <div class="container">
            <a class="rk-logo" href="{{ route('home') }}">
                <img src="{{ asset('img/logo-mark.svg') }}" alt="" width="32" height="32">
                <span>RuangKu<small>{{ __('Peminjaman Ruangan') }}</small></span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navUtama"
                    aria-controls="navUtama" aria-expanded="false" aria-label="{{ __('menu.buka_menu') }}">
                <i class="bi bi-list fs-4"></i>
            </button>

            <div class="collapse navbar-collapse" id="navUtama">
                <ul class="navbar-nav ms-lg-4 me-auto gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ __('menu.ketersediaan') }}</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('ruangan.*') || request()->routeIs('booking.create') ? 'active' : '' }}"
                           href="{{ route('ruangan.index') }}">{{ __('menu.ruangan') }}</a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('booking.index') ? 'active' : '' }}" href="{{ route('booking.index') }}">{{ __('menu.booking_saya') }}</a>
                        </li>
                        @if(auth()->user()->isAdmin())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('admin.*') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                                    {{ __('menu.dashboard_admin') }}
                                    @if($jumlahMenunggu > 0)
                                        <span class="rk-angka-kecil" title="{{ __('Pengajuan menunggu') }}">{{ $jumlahMenunggu }}</span>
                                    @endif
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <div class="d-flex align-items-center gap-2 flex-wrap mt-2 mt-lg-0">
                    <div class="rk-bahasa" role="group" aria-label="{{ __('menu.bahasa') }}">
                        <a href="{{ route('locale.switch', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'aktif' : '' }}" lang="id" hreflang="id">ID</a>
                        <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'aktif' : '' }}" lang="en" hreflang="en">EN</a>
                    </div>

                    @guest
                        <a href="{{ route('login') }}" class="btn btn-sm btn-rk-lembut">{{ __('menu.masuk') }}</a>
                        <a href="{{ route('register') }}" class="btn btn-sm btn-rk">{{ __('menu.daftar') }}</a>
                    @else
                        <div class="dropdown">
                            <button class="rk-akun-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <span class="rk-avatar" aria-hidden="true">{{ auth()->user()->inisial() }}</span>
                                <span>{{ \Illuminate\Support\Str::words(auth()->user()->name, 1, '') }}</span>
                                <i class="bi bi-chevron-down small"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li class="px-2 pt-1 pb-2">
                                    <div class="fw-semibold">{{ auth()->user()->name }}</div>
                                    <div class="rk-kecil rk-redup">{{ auth()->user()->email }}</div>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="{{ route('profil.edit') }}"><i class="bi bi-person-circle"></i>{{ __('menu.profil') }}</a></li>
                                <li><a class="dropdown-item" href="{{ route('booking.index') }}"><i class="bi bi-calendar2-check"></i>{{ __('menu.booking_saya') }}</a></li>
                                @if(auth()->user()->isAdmin())
                                    <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-shield-lock"></i>{{ __('menu.dashboard_admin') }}</a></li>
                                @endif
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right"></i>{{ __('menu.keluar') }}</button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    @endguest
                </div>
            </div>
        </div>
    </nav>
</header>
