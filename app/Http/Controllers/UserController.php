<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
    use AuthorizesRequests;

    /**
     * FORM EDIT USER (ADMIN)
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return view('users.edit', compact('user'));
    }

    /**
     * UPDATE USER (ADMIN)
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        // VALIDASI
        $validated = $request->validate([
            'nama'              => 'required|string|max:255',
            'email'             => 'required|email|unique:users,email,' . $user->id,
            'pekerjaan'         => 'nullable|string|max:255',
            'kota'              => 'nullable|string|max:255',
            'bio_profil'        => 'nullable|string',
            'background_profil' => 'nullable|integer|min:1|max:12',
            'gambar_profil'     => 'nullable|image|max:2048',
        ]);

        // HANDLE FOTO PROFIL
        if ($request->hasFile('gambar_profil')) {
            $file = $request->file('gambar_profil');
            $filename = time() . '_' . $file->getClientOriginalName();

            $file->storeAs('uploads', $filename, 'public');

            $validated['gambar_profil'] = $filename;
        }

        // UPDATE DATA
        $user->update($validated);

        return redirect()
            ->route('members.index')
            ->with('success', 'Data user berhasil diperbarui');
    }

    /**
     * DELETE USER (ADMIN / OWNER)
     */
    public function destroy(User $user)
    {
        $this->authorize('delete', $user);

        $nama = $user->nama;

        $user->delete(); // kalau soft delete → aman

        return redirect()
            ->route('members.index')
            ->with('success', "User \"$nama\" berhasil dihapus");
    }
}
