@props(['ruangan'])

<a href="{{ route('ruangan.show', $ruangan) }}" {{ $attributes->merge(['class' => 'rk-kartu']) }}>
    <x-ruangan-cover :ruangan="$ruangan" />
    <div class="rk-kartu-isi">
        <span class="rk-kecil rk-redup">{{ $ruangan->labelTipe() }}</span>
        <h3>{{ $ruangan->nama }}</h3>
        <div class="rk-meta">
            <span><i class="bi bi-building"></i>{{ $ruangan->gedung->nama }}, {{ __('lantai :n', ['n' => $ruangan->lantai]) }}</span>
            <span><i class="bi bi-people"></i>{{ __(':n orang', ['n' => $ruangan->kapasitas]) }}</span>
        </div>
        <div class="rk-ikon-fasilitas" aria-label="{{ __('Fasilitas') }}">
            @foreach($ruangan->fasilitas->take(5) as $f)
                <span title="{{ $f->nama }}"><i class="bi bi-{{ $f->ikon }}" aria-hidden="true"></i><span class="visually-hidden">{{ $f->nama }}</span></span>
            @endforeach
            @if($ruangan->fasilitas->count() > 5)
                <span class="lebih">+{{ $ruangan->fasilitas->count() - 5 }}</span>
            @endif
        </div>
    </div>
</a>
