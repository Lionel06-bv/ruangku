<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use App\Models\Gedung;
use App\Models\Ruangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class RuanganController extends Controller
{
    private const FOLDER_FOTO = 'uploads/ruangan';

    public function index(Request $request)
    {
        $ruangan = Ruangan::with('gedung')
            ->withCount('fasilitas')
            ->withCount(['bookings as dipakai_count' => fn($q) => $q->disetujui()])
            ->filter($request->only('q', 'gedung'))
            ->orderBy('kode')
            ->paginate(12)
            ->withQueryString();

        return view('admin.ruangan.index', [
            'ruangan' => $ruangan,
            'daftarGedung' => Gedung::orderBy('kode')->get(),
            'jumlahArsip' => Ruangan::onlyTrashed()->count(),
        ]);
    }

    public function create()
    {
        return view('admin.ruangan.create', $this->dataForm(new Ruangan()));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        $data['foto'] = $this->simpanFoto($request);

        $ruangan = Ruangan::create($data);
        $ruangan->fasilitas()->sync($request->input('fasilitas', []));

        return redirect()->route('admin.ruangan.index')->with('success', __('pesan.ruangan_ditambah', ['nama' => $ruangan->nama]));
    }

    public function edit(Ruangan $ruangan)
    {
        return view('admin.ruangan.edit', $this->dataForm($ruangan));
    }

    public function update(Request $request, Ruangan $ruangan)
    {
        $data = $this->validasi($request, $ruangan);

        if($request->hasFile('foto')) {
            $this->hapusFoto($ruangan->foto);
            $data['foto'] = $this->simpanFoto($request);
        } elseif($request->boolean('hapus_foto')) {
            $this->hapusFoto($ruangan->foto);
            $data['foto'] = null;
        }

        $ruangan->update($data);
        $ruangan->fasilitas()->sync($request->input('fasilitas', []));

        return redirect()->route('admin.ruangan.index')->with('success', __('pesan.ruangan_diubah', ['nama' => $ruangan->nama]));
    }

    public function destroy(Ruangan $ruangan)
    {
        $ruangan->delete();

        return redirect()->route('admin.ruangan.index')->with('success', __('pesan.ruangan_diarsipkan', ['nama' => $ruangan->nama]));
    }

    public function arsip()
    {
        return view('admin.ruangan.arsip', [
            'ruangan' => Ruangan::onlyTrashed()->with('gedung')->orderByDesc('deleted_at')->get(),
        ]);
    }

    public function restore(int $id)
    {
        $ruangan = Ruangan::onlyTrashed()->findOrFail($id);
        $ruangan->restore();

        return redirect()->route('admin.ruangan.arsip')->with('success', __('pesan.ruangan_dipulihkan', ['nama' => $ruangan->nama]));
    }

    private function validasi(Request $request, ?Ruangan $ruangan = null): array
    {
        $request->merge(['kode' => strtoupper(trim((string)$request->input('kode')))]);

        return $request->validate([
            'kode' => ['required', 'string', 'max:12', 'regex:/^[A-Z]{1,3}-[0-9]{2,4}$/', Rule::unique('ruangans', 'kode')->ignore($ruangan?->id)],
            'nama' => ['required', 'string', 'min:3', 'max:80'],
            'gedung_id' => ['required', 'exists:gedungs,id'],
            'lantai' => ['required', 'integer', 'min:1', 'max:50'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:1000'],
            'tipe' => ['required', Rule::in(Ruangan::TIPE)],
            'deskripsi' => ['nullable', 'string', 'max:600'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['integer', 'exists:fasilitas,id'],
        ]);
    }

    private function dataForm(Ruangan $ruangan): array
    {
        return [
            'ruangan' => $ruangan,
            'daftarGedung' => Gedung::orderBy('kode')->get(),
            'daftarFasilitas' => Fasilitas::orderBy('nama')->get(),
            'fasilitasTerpilih' => old('fasilitas', $ruangan->exists ? $ruangan->fasilitas->pluck('id')->all() : []),
        ];
    }

    private function simpanFoto(Request $request): ?string
    {
        if(!$request->hasFile('foto')) {
            return null;
        }

        $file = $request->file('foto');
        $nama = Str::slug($request->input('kode')) . '-' . now()->format('YmdHis') . '.' . $file->extension();
        $file->move(public_path(self::FOLDER_FOTO), $nama);

        return $nama;
    }

    private function hapusFoto(?string $nama): void
    {
        if($nama) {
            File::delete(public_path(self::FOLDER_FOTO . '/' . $nama));
        }
    }
}
