<?php

use Illuminate\Support\Carbon;

if(!function_exists('jam_rk')) {
    function jam_rk(?string $jam): string
    {
        if(!$jam) {
            return '-';
        }

        $hm = substr($jam, 0, 5);

        return app()->getLocale() === 'id' ? str_replace(':', '.', $hm) : $hm;
    }
}

if(!function_exists('tanggal_rk')) {
    function tanggal_rk($tanggal, string $format = 'l, j F Y'): string
    {
        if(!$tanggal) {
            return '-';
        }

        return Carbon::parse($tanggal)->locale(app()->getLocale())->translatedFormat($format);
    }
}

if(!function_exists('durasi_rk')) {
    function durasi_rk(int|float $menit): string
    {
        $menit = (int)round($menit);
        $jam = intdiv($menit, 60);
        $sisa = $menit % 60;

        $bagian = [];
        if($jam > 0) {
            $bagian[] = trans_choice('label.durasi.jam', $jam, ['n' => $jam]);
        }
        if($sisa > 0 || $jam === 0) {
            $bagian[] = trans_choice('label.durasi.menit', $sisa, ['n' => $sisa]);
        }

        return implode(' ', $bagian);
    }
}

if(!function_exists('slot_jam')) {
    function slot_jam(string $dari, string $sampai): array
    {
        $slot = [];
        $waktu = Carbon::createFromFormat('H:i', $dari);
        $akhir = Carbon::createFromFormat('H:i', $sampai);

        while($waktu <= $akhir) {
            $slot[] = $waktu->format('H:i');
            $waktu->addMinutes(30);
        }

        return $slot;
    }
}
