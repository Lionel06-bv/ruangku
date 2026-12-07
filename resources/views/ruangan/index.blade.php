@extends('layouts.app')

@section('title', __('Daftar ruangan'))

@section('content')
    @php
        $adaFilter = collect($filter)->filter(fn($v) => filled($v))->isNotEmpty();
        $fasilitasDipilih = collect($filter['fasilitas'] ?? [])->map(fn($id) => (int)$id)->all();
    @endphp

    <header class="rk-kepala">
        <div class="container">
            <h1>{{ __('Daftar ruangan') }}</h1>
            <p class="rk-lead mb-0">{{ __('Seluruh ruangan yang dapat dipinjam beserta kapasitas dan fasilitasnya. Buka detail ruangan untuk melihat jadwal yang sudah terisi.') }}</p>
        </div>
    </header>

    <div class="container rk-isi">
        <div class="row g-4">
            <aside class="col-lg-3">
                <button class="btn btn-rk-lembut w-100 d-lg-none mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#panelFilter" aria-expanded="false" aria-controls="panelFilter">
                    <i class="bi bi-funnel me-1"></i> {{ __('Tampilkan filter') }}
                </button>
                <div class="collapse d-lg-block" id="panelFilter">
                    <form method="GET" action="{{ route('ruangan.index') }}" class="rk-filter">
                        <h2>{{ __('Saring ruangan') }}</h2>

                        <div class="mb-3">
                            <label for="q" class="form-label">{{ __('Nama atau kode') }}</label>
                            <div class="input-group">
                                <span class="input-group-text border-end-0"><i class="bi bi-search"></i></span>
                                <input type="search" id="q" name="q" value="{{ $filter['q'] ?? '' }}" class="form-control border-start-0 ps-0" placeholder="{{ __('Contoh: A-204') }}">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="gedung" class="form-label">{{ __('Gedung') }}</label>
                            <select id="gedung" name="gedung" class="form-select">
                                <option value="">{{ __('Semua gedung') }}</option>
                                @foreach($daftarGedung as $g)
                                    <option value="{{ $g->id }}" @selected(($filter['gedung'] ?? null) == $g->id)>{{ $g->nama }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="tipe" class="form-label">{{ __('Tipe ruangan') }}</label>
                            <select id="tipe" name="tipe" class="form-select">
                                <option value="">{{ __('Semua tipe') }}</option>
                                @foreach(\App\Models\Ruangan::TIPE as $tipe)
                                    <option value="{{ $tipe }}" @selected(($filter['tipe'] ?? null) === $tipe)>{{ __('label.tipe_ruangan.' . $tipe) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="kapasitas" class="form-label">{{ __('Peserta minimal') }}</label>
                            <div class="input-group">
                                <input type="number" id="kapasitas" name="kapasitas" min="1" max="1000" value="{{ $filter['kapasitas'] ?? '' }}" class="form-control" placeholder="30">
                                <span class="input-group-text">{{ __('orang') }}</span>
                            </div>
                        </div>

                        <fieldset class="mb-4">
                            <legend class="form-label fs-6">{{ __('Fasilitas') }}</legend>
                            <div class="rk-chip-grup">
                                @foreach($daftarFasilitas as $f)
                                    <label class="rk-chip">
                                        <input type="checkbox" name="fasilitas[]" value="{{ $f->id }}" @checked(in_array($f->id, $fasilitasDipilih, true))>
                                        <span><i class="bi bi-{{ $f->ikon }}"></i>{{ $f->nama }}</span>
                                    </label>
                                @endforeach
                            </div>
                        </fieldset>

                        <button type="submit" class="btn btn-rk w-100">{{ __('Terapkan filter') }}</button>
                        @if($adaFilter)
                            <a href="{{ route('ruangan.index') }}" class="btn btn-rk-lembut w-100 mt-2">{{ __('menu.tombol.reset') }}</a>
                        @endif
                    </form>
                </div>
            </aside>

            <div class="col-lg-9">
                <div class="rk-hasil-info">
                    <p class="mb-0 rk-redup">
                        {{ trans_choice('{0} Tidak ada ruangan yang cocok|{1} :n ruangan ditemukan|[2,*] :n ruangan ditemukan', $ruangan->total(), ['n' => $ruangan->total()]) }}
                    </p>
                </div>

                @if($ruangan->isEmpty())
                    <div class="rk-kosong">
                        <i class="bi bi-door-closed"></i>
                        <h3>{{ __('Tidak ada ruangan yang sesuai') }}</h3>
                        <p>{{ __('Kurangi fasilitas yang dicentang atau ubah jumlah peserta minimal.') }}</p>
                        <a href="{{ route('ruangan.index') }}" class="btn btn-rk-garis mt-2">{{ __('menu.tombol.reset') }}</a>
                    </div>
                @else
                    <div class="row g-4">
                        @foreach($ruangan as $r)
                            <div class="col-md-6 col-xl-4">
                                <x-kartu-ruangan :ruangan="$r" />
                            </div>
                        @endforeach
                    </div>

                    {{ $ruangan->links() }}
                @endif
            </div>
        </div>
    </div>
@endsection
