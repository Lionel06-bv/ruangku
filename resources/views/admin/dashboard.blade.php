@extends('layouts.admin')

@section('title', __('menu.dashboard_admin'))
@section('admin_sub', tanggal_rk(today()))
@section('admin_judul', __('Dashboard admin'))

@section('admin_aksi')
    <a href="{{ route('admin.peminjaman.index') }}" class="btn btn-rk">
        <i class="bi bi-calendar2-check me-1"></i>{{ __('Periksa pengajuan') }}
    </a>
@endsection

@section('admin_content')
    @php
        $maksRuangan = max($ruanganTerpopuler->max('jumlah') ?? 1, 1);
        $maksHari = max($perHari->max(), 1);
        $maksTipe = max($perTipePeminjam->max() ?? 1, 1);
    @endphp

    <dl class="rk-statistik">
        <div class="rk-stat sorot">
            <dt><i class="bi bi-hourglass-split"></i>{{ __('Menunggu keputusan') }}</dt>
            <dd>{{ $ringkasan['menunggu'] }}</dd>
        </div>
        <div class="rk-stat">
            <dt><i class="bi bi-calendar2-check"></i>{{ __('Total disetujui') }}</dt>
            <dd>{{ $ringkasan['disetujui'] }} <small>{{ __('dari :n pengajuan', ['n' => $ringkasan['total']]) }}</small></dd>
        </div>
        <div class="rk-stat">
            <dt><i class="bi bi-clock"></i>{{ __('Total jam terpakai') }}</dt>
            <dd>{{ $ringkasan['total_jam'] }} <small>{{ __('jam') }}</small></dd>
        </div>
        <div class="rk-stat">
            <dt><i class="bi bi-hourglass"></i>{{ __('Rata-rata durasi') }}</dt>
            <dd class="fs-5 pt-1">{{ durasi_rk($ringkasan['rata_durasi']) }}</dd>
        </div>
    </dl>

    <div class="row g-3">
        <div class="col-lg-7">
            <section class="rk-kotak">
                <h2>{{ __('Ruangan paling sering dipakai') }} <a href="{{ route('admin.ruangan.index') }}" class="rk-tautan">{{ __('Semua ruangan') }}</a></h2>
                <div class="rk-batang">
                    @forelse($ruanganTerpopuler as $i => $item)
                        <div class="rk-batang-baris">
                            <span class="nama"><span class="rk-plat me-2">{{ $item['ruangan']->kode }}</span>{{ $item['ruangan']->nama }}</span>
                            <div class="rk-batang-trek" title="{{ durasi_rk($item['menit']) }}">
                                <div class="rk-batang-isi" style="width: {{ round($item['jumlah'] / $maksRuangan * 100) }}%; animation-delay: {{ $i * 0.08 }}s"></div>
                            </div>
                            <span class="angka">{{ $item['jumlah'] }}</span>
                        </div>
                    @empty
                        <p class="rk-redup mb-0">{{ __('Belum ada data.') }}</p>
                    @endforelse
                </div>
            </section>
        </div>

        <div class="col-lg-5">
            <section class="rk-kotak">
                <h2>{{ __('Peminjaman disetujui per hari') }}</h2>
                <div class="rk-kolom-hari">
                    @foreach($perHari as $hari => $jumlah)
                        <div>
                            <b>{{ $jumlah }}</b>
                            <span class="isi" style="height: {{ max(round($jumlah / $maksHari * 100), 3) }}%; animation-delay: {{ $hari * 0.06 }}s"
                                  title="{{ $jumlah }}"></span>
                            <small>{{ __('label.hari_singkat.' . $hari) }}</small>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="col-lg-7">
            <section class="rk-kotak">
                <h2>{{ __('Pengajuan menunggu terlama') }} <a href="{{ route('admin.peminjaman.index') }}" class="rk-tautan">{{ __('Proses sekarang') }}</a></h2>
                @forelse($menungguTerbaru as $b)
                    <div class="d-flex justify-content-between align-items-center gap-3 py-2 {{ !$loop->last ? 'border-bottom' : '' }}" style="border-color: var(--rk-garis) !important">
                        <div class="d-flex gap-3 align-items-center">
                            <span class="rk-plat">{{ $b->ruangan->kode }}</span>
                            <div>
                                <div class="fw-semibold">{{ $b->user->name }}</div>
                                <div class="rk-kecil rk-redup">{{ tanggal_rk($b->tanggal, 'D, j M') }}, {{ $b->rentangJam() }}</div>
                            </div>
                        </div>
                        <span class="rk-kecil rk-redup text-end">{{ $b->created_at->locale(app()->getLocale())->diffForHumans() }}</span>
                    </div>
                @empty
                    <p class="rk-redup mb-0">{{ __('Tidak ada pengajuan yang menunggu.') }}</p>
                @endforelse
            </section>
        </div>

        <div class="col-lg-5">
            <section class="rk-kotak">
                <h2>{{ __('Peminjaman per tipe peminjam') }}</h2>
                <div class="rk-batang">
                    @foreach($perTipePeminjam as $tipe => $jumlah)
                        <div class="rk-batang-baris">
                            <span class="nama">{{ __('label.tipe_peminjam.' . $tipe) }}</span>
                            <div class="rk-batang-trek"><div class="rk-batang-isi" style="width: {{ round($jumlah / $maksTipe * 100) }}%; animation-delay: {{ $loop->index * 0.08 }}s"></div></div>
                            <span class="angka">{{ $jumlah }}</span>
                        </div>
                    @endforeach
                </div>
                <hr class="rk-pemisah my-3">
                <dl class="row mb-0 rk-kecil">
                    @foreach($perStatus as $status => $jumlah)
                        <dt class="col-7 fw-normal"><x-status :status="$status" /></dt>
                        <dd class="col-5 text-end fw-bold mb-2">{{ $jumlah }}</dd>
                    @endforeach
                </dl>
            </section>
        </div>

        <div class="col-12">
            <section class="rk-kotak">
                <h2>{{ __('Dipakai hari ini') }} <span class="rk-kecil rk-redup fw-normal">{{ trans_choice('{0} tidak ada jadwal|[1,*] :n jadwal', $hariIni->count(), ['n' => $hariIni->count()]) }}</span></h2>
                @if($hariIni->isEmpty())
                    <p class="rk-redup mb-0">{{ __('Tidak ada ruangan yang dipakai hari ini.') }}</p>
                @else
                    <div class="rk-tabel-wrap">
                        <table class="rk-tabel">
                            <thead>
                                <tr>
                                    <th>{{ __('Jam') }}</th>
                                    <th>{{ __('Ruangan') }}</th>
                                    <th>{{ __('Peminjam') }}</th>
                                    <th>{{ __('Keperluan') }}</th>
                                    <th class="text-end">{{ __('Peserta') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($hariIni->take(8) as $b)
                                    <tr>
                                        <td class="text-nowrap fw-semibold">{{ $b->rentangJam() }}</td>
                                        <td class="text-nowrap"><span class="rk-plat">{{ $b->ruangan->kode }}</span></td>
                                        <td>{{ $b->user->name }}</td>
                                        <td>{{ $b->keperluan }}</td>
                                        <td class="text-end">{{ $b->jumlah_peserta }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($hariIni->count() > 8)
                        <p class="rk-kecil rk-redup mt-3 mb-0">{{ __('Dan :n jadwal lainnya hari ini.', ['n' => $hariIni->count() - 8]) }}</p>
                    @endif
                @endif
            </section>
        </div>
    </div>
@endsection
