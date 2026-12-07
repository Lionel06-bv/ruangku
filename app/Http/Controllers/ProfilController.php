<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user()->load('profile');

        return view('profil.edit', [
            'user' => $user,
            'profile' => $user->profile ?? new Profile(),
            'jumlahBooking' => $user->bookings()->count(),
        ]);
    }

    public function update(Request $request)
    {
        $user = $request->user();
        $profileId = $user->profile?->id;

        $data = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'nomor_induk' => ['required', 'string', 'alpha_num', 'min:5', 'max:30', Rule::unique('profiles', 'nomor_induk')->ignore($profileId)],
            'tipe_peminjam' => ['required', Rule::in(Profile::TIPE)],
            'nama_organisasi' => ['nullable', 'required_if:tipe_peminjam,' . Profile::TIPE_ORGANISASI, 'string', 'max:100'],
            'no_hp' => ['required', 'regex:/^(\+62|62|0)8[0-9]{7,12}$/'],
        ]);

        $user->update(['name' => $data['name']]);

        $user->profile()->updateOrCreate(['user_id' => $user->id], [
            'nomor_induk' => strtoupper($data['nomor_induk']),
            'tipe_peminjam' => $data['tipe_peminjam'],
            'nama_organisasi' => $data['tipe_peminjam'] === Profile::TIPE_ORGANISASI ? $data['nama_organisasi'] : null,
            'no_hp' => $data['no_hp'],
        ]);

        return redirect()->intended(route('profil.edit'))->with('success', __('pesan.profil_disimpan'));
    }
}
