<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class ProfileController extends Controller
{
    /**
     * FORM EDIT PROFIL
     */
    public function edit(Request $request)
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * UPDATE PROFIL
     */
    public function update(Request $request)
    {
        $user = $request->user();

        $request->validate([
            'nama' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
            'pekerjaan' => 'nullable|string|max:255',
            'kota' => 'nullable|string|max:255',
            'bio_profil' => 'nullable|string',
            'gambar_profil' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'background_profil' => 'required|integer|min:1|max:12',
        ]);

        // UPDATE DATA
        $user->update([
            'nama' => $request->nama,
            'tanggal_lahir' => $request->tanggal_lahir,
            'pekerjaan' => $request->pekerjaan,
            'kota' => $request->kota,
            'bio_profil' => $request->bio_profil,
            'background_profil' => $request->background_profil,
        ]);

        // UPLOAD FOTO
        if ($request->hasFile('gambar_profil')) {
            $file = $request->file('gambar_profil');
            $filename = Str::slug($user->nama) . '-' . time() . '.' . $file->extension();
            $file->storeAs('uploads', $filename, 'public');

            $user->update([
                'gambar_profil' => $filename,
            ]);
        }

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Profil berhasil diperbarui');
    }

    /**
     * HAPUS AKUN SENDIRI
     */
    public function destroy(Request $request)
    {
        $request->validate([
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();
        $nama = $user->nama;

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')
            ->with('success', "Akun \"$nama\" berhasil dihapus");
    }
}
