<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class UserController extends Controller
{
    use AuthorizesRequests; // ✅ INI WAJIB

    /**
     * ADMIN / OWNER boleh hapus user
     */
    public function destroy(User $user)
    {
        // 🔐 CEK POLICY
        $this->authorize('delete', $user);

        // Optional: cegah hapus diri sendiri
        if (auth()->id() === $user->id) {
            return back()->with('status', 'Tidak bisa menghapus akun sendiri');
        }

        $user->delete();

        return redirect()
            ->route('members.index')
            ->with('status', 'User berhasil dihapus');
    }

    /**
     * FORM EDIT USER (ADMIN / OWNER)
     */
    public function edit(User $user)
    {
        $this->authorize('update', $user);

        return view('users.edit', compact('user'));
    }

    /**
     * UPDATE USER (ADMIN / OWNER)
     */
    public function update(Request $request, User $user)
    {
        $this->authorize('update', $user);

        $request->validate([
            'nama' => 'required|string|max:255',
            'pekerjaan' => 'nullable|string|max:255',
            'kota' => 'nullable|string|max:255',
            'bio_profil' => 'nullable|string',
        ]);

        $user->update($request->only([
            'nama',
            'pekerjaan',
            'kota',
            'bio_profil',
        ]));

        return redirect()
            ->route('members.index')
            ->with('status', 'Profil user berhasil diperbarui');
    }
}
