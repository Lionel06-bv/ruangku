@php
    $ikon = ['success' => 'check2-circle', 'error' => 'exclamation-triangle', 'warning' => 'info-circle', 'info' => 'info-circle'];
@endphp

<div class="rk-toasts" aria-live="polite">
    @foreach($ikon as $jenis => $namaIkon)
        @if(session($jenis))
            <div class="rk-toast {{ $jenis }}" role="status">
                <i class="bi bi-{{ $namaIkon }}"></i>
                <p>{{ session($jenis) }}</p>
                <button type="button" class="btn-close" aria-label="{{ __('Tutup') }}"></button>
            </div>
        @endif
    @endforeach

    @if($errors->any() && !session('error'))
        <div class="rk-toast error" role="alert">
            <i class="bi bi-exclamation-triangle"></i>
            <p>{{ __('Terdapat isian yang belum sesuai. Periksa kolom yang ditandai merah.') }}</p>
            <button type="button" class="btn-close" aria-label="{{ __('Tutup') }}"></button>
        </div>
    @endif
</div>
