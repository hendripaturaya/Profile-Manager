<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProfileUpdateRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Tampilkan halaman edit profil
     */
    public function edit(Request $request): View
    {
        return view('profile.edit', [
            'user' => $request->user(),
        ]);
    }

    /**
     * Simpan perubahan profil
     */
    public function update(ProfileUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();

        /* ============================
         | UPDATE DATA PROFIL
         ============================ */
        $user->nama             = $request->nama;
        $user->tanggal_lahir    = $request->tanggal_lahir;
        $user->pekerjaan        = $request->pekerjaan;
        $user->kota             = $request->kota;
        $user->bio_profil       = $request->bio_profil;
        $user->background_profil= $request->background_profil ?? 1;

        /* ============================
         | UPLOAD FOTO PROFIL
         ============================ */
        if ($request->hasFile('gambar_profil')) {
            $file = $request->file('gambar_profil');

            $filename = Str::slug($user->nama)
                        . '-' . time()
                        . '.' . $file->getClientOriginalExtension();

            $file->storeAs('uploads', $filename, 'public');

            $user->gambar_profil = $filename;
        }

        $user->save();

        return Redirect::route('profile.edit')
            ->with('status', 'Profil berhasil diperbarui');
    }

    /**
     * Hapus akun user
     */
    public function destroy(Request $request): RedirectResponse
    {
        $request->validateWithBag('userDeletion', [
            'password' => ['required', 'current_password'],
        ]);

        $user = $request->user();

        Auth::logout();
        $user->delete();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return Redirect::to('/');
    }
}
