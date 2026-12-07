<div class="row g-4">
    <div class="col-lg-8">
        <div class="rk-panel">
            <div class="row g-3">
                <div class="col-sm-4">
                    <label for="kode" class="form-label">{{ __('Kode ruangan') }}</label>
                    <input type="text" id="kode" name="kode" value="{{ old('kode', $ruangan->kode) }}" class="form-control text-uppercase @error('kode') is-invalid @enderror" placeholder="A-204" required>
                    @error('kode')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-8">
                    <label for="nama" class="form-label">{{ __('Nama ruangan') }}</label>
                    <input type="text" id="nama" name="nama" value="{{ old('nama', $ruangan->nama) }}" class="form-control @error('nama') is-invalid @enderror" required>
                    @error('nama')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-sm-6">
                    <label for="gedung_id" class="form-label">{{ __('Gedung') }}</label>
                    <select id="gedung_id" name="gedung_id" class="form-select @error('gedung_id') is-invalid @enderror" required>
                        <option value="">{{ __('Pilih gedung') }}</option>
                        @foreach($daftarGedung as $g)
                            <option value="{{ $g->id }}" @selected(old('gedung_id', $ruangan->gedung_id) == $g->id)>{{ $g->kode }}, {{ $g->nama }}</option>
                        @endforeach
                    </select>
                    @error('gedung_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-3 col-6">
                    <label for="lantai" class="form-label">{{ __('Lantai') }}</label>
                    <input type="number" id="lantai" name="lantai" min="1" max="50" value="{{ old('lantai', $ruangan->lantai) }}" class="form-control @error('lantai') is-invalid @enderror" required>
                    @error('lantai')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-sm-3 col-6">
                    <label for="kapasitas" class="form-label">{{ __('Kapasitas') }}</label>
                    <input type="number" id="kapasitas" name="kapasitas" min="1" max="1000" value="{{ old('kapasitas', $ruangan->kapasitas) }}" class="form-control @error('kapasitas') is-invalid @enderror" required>
                    @error('kapasitas')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label for="tipe" class="form-label">{{ __('Tipe ruangan') }}</label>
                    <select id="tipe" name="tipe" class="form-select @error('tipe') is-invalid @enderror" required>
                        <option value="">{{ __('Pilih tipe') }}</option>
                        @foreach(\App\Models\Ruangan::TIPE as $tipe)
                            <option value="{{ $tipe }}" @selected(old('tipe', $ruangan->tipe) === $tipe)>{{ __('label.tipe_ruangan.' . $tipe) }}</option>
                        @endforeach
                    </select>
                    @error('tipe')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label for="deskripsi" class="form-label">{{ __('Deskripsi') }}</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="600" class="form-control @error('deskripsi') is-invalid @enderror"
                              placeholder="{{ __('Kondisi ruangan dan aturan pemakaian') }}">{{ old('deskripsi', $ruangan->deskripsi) }}</textarea>
                    @error('deskripsi')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <fieldset>
                        <legend class="form-label fs-6">{{ __('Fasilitas yang tersedia') }}</legend>
                        <div class="rk-chip-grup">
                            @foreach($daftarFasilitas as $f)
                                <label class="rk-chip">
                                    <input type="checkbox" name="fasilitas[]" value="{{ $f->id }}" @checked(in_array($f->id, array_map('intval', $fasilitasTerpilih), true))>
                                    <span><i class="bi bi-{{ $f->ikon }}"></i>{{ $f->nama }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('fasilitas')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                    </fieldset>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="rk-panel">
            <label for="foto" class="form-label">{{ __('Foto ruangan') }}</label>
            <div class="rk-pratinjau-foto mb-3" data-pratinjau-foto>
                @if($ruangan->foto)
                    <img src="{{ $ruangan->fotoUrl() }}" alt="">
                @else
                    <span class="p-3"><i class="bi bi-image fs-3 d-block mb-1"></i>{{ __('Tanpa foto, sampul memakai ilustrasi denah.') }}</span>
                @endif
            </div>
            <input type="file" id="foto" name="foto" accept="image/jpeg,image/png,image/webp" class="form-control @error('foto') is-invalid @enderror" data-input-foto>
            @error('foto')
                <div class="invalid-feedback">{{ $message }}</div>
            @else
                <div class="form-text">{{ __('JPG, PNG, atau WEBP. Maksimal 2 MB.') }}</div>
            @enderror

            @if($ruangan->foto)
                <div class="form-check mt-3">
                    <input class="form-check-input" type="checkbox" name="hapus_foto" value="1" id="hapus_foto">
                    <label class="form-check-label" for="hapus_foto">{{ __('Hapus foto sekarang') }}</label>
                </div>
            @endif
        </div>

        <div class="d-grid gap-2 mt-3">
            <button type="submit" class="btn btn-lg btn-rk">{{ $ruangan->exists ? __('menu.tombol.simpan_perubahan') : __('Tambah ruangan') }}</button>
            <a href="{{ route('admin.ruangan.index') }}" class="btn btn-rk-lembut">{{ __('menu.tombol.batal') }}</a>
        </div>
    </div>
</div>
