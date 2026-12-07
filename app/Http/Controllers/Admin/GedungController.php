<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Gedung;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class GedungController extends Controller
{
    public function index()
    {
        return view('admin.gedung.index', [
            'gedung' => Gedung::withCount('ruangans')->orderBy('kode')->get(),
        ]);
    }

    public function create()
    {
        return view('admin.gedung.form', ['gedung' => new Gedung()]);
    }

    public function store(Request $request)
    {
        $gedung = Gedung::create($this->validasi($request));

        return redirect()->route('admin.gedung.index')->with('success', __('pesan.gedung_ditambah', ['nama' => $gedung->nama]));
    }

    public function edit(Gedung $gedung)
    {
        return view('admin.gedung.form', ['gedung' => $gedung]);
    }

    public function update(Request $request, Gedung $gedung)
    {
        $gedung->update($this->validasi($request, $gedung));

        return redirect()->route('admin.gedung.index')->with('success', __('pesan.gedung_diubah', ['nama' => $gedung->nama]));
    }

    public function destroy(Gedung $gedung)
    {
        if($gedung->ruangans()->withTrashed()->exists()) {
            return back()->with('error', __('pesan.gedung_masih_dipakai', ['nama' => $gedung->nama]));
        }

        $gedung->delete();

        return redirect()->route('admin.gedung.index')->with('success', __('pesan.gedung_dihapus', ['nama' => $gedung->nama]));
    }

    private function validasi(Request $request, ?Gedung $gedung = null): array
    {
        $request->merge(['kode' => strtoupper((string)$request->input('kode'))]);

        return $request->validate([
            'kode' => ['required', 'alpha', 'max:5', Rule::unique('gedungs', 'kode')->ignore($gedung?->id)],
            'nama' => ['required', 'string', 'min:3', 'max:80'],
            'jumlah_lantai' => ['required', 'integer', 'min:1', 'max:50'],
            'deskripsi' => ['nullable', 'string', 'max:500'],
        ]);
    }
}
