<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fasilitas;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FasilitasController extends Controller
{
    public const IKON = [
        'projector', 'snow', 'easel', 'tv', 'speaker', 'mic', 'wifi', 'pc-display',
        'camera-video', 'plug', 'table', 'square-half', 'lightbulb', 'printer',
        'music-note-beamed', 'display', 'layers', 'check2-circle',
    ];

    public function index()
    {
        return view('admin.fasilitas.index', [
            'fasilitas' => Fasilitas::withCount('ruangans')->orderBy('nama')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.fasilitas.form', ['fasilitas' => new Fasilitas(), 'daftarIkon' => self::IKON]);
    }

    public function store(Request $request)
    {
        $fasilitas = Fasilitas::create($this->validasi($request));

        return redirect()->route('admin.fasilitas.index')->with('success', __('pesan.fasilitas_ditambah', ['nama' => $fasilitas->nama]));
    }

    public function edit(Fasilitas $fasilitas)
    {
        return view('admin.fasilitas.form', ['fasilitas' => $fasilitas, 'daftarIkon' => self::IKON]);
    }

    public function update(Request $request, Fasilitas $fasilitas)
    {
        $fasilitas->update($this->validasi($request, $fasilitas));

        return redirect()->route('admin.fasilitas.index')->with('success', __('pesan.fasilitas_diubah', ['nama' => $fasilitas->nama]));
    }

    public function destroy(Fasilitas $fasilitas)
    {
        $fasilitas->delete();

        return redirect()->route('admin.fasilitas.index')->with('success', __('pesan.fasilitas_dihapus', ['nama' => $fasilitas->nama]));
    }

    private function validasi(Request $request, ?Fasilitas $fasilitas = null): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'min:2', 'max:60', Rule::unique('fasilitas', 'nama')->ignore($fasilitas?->id)],
            'ikon' => ['required', Rule::in(self::IKON)],
        ]);
    }
}
