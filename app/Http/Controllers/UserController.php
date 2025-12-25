<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * FORM EDIT USER (ADMIN)
     */
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    /**
     * UPDATE USER (ADMIN)
     */
    public function update(Request $request, User $user)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
        ]);

        $user->update([
            'nama' => $request->nama,
            'email' => $request->email,
        ]);

        return redirect()
            ->route('members.index')
            ->with('success', 'Data user berhasil diperbarui');
    }

    /**
     * DELETE USER (ADMIN / OWNER)
     */
    public function destroy(User $user)
    {
        $nama = $user->nama;

        $user->delete();

        return redirect()
            ->route('members.index')
            ->with('success', "User \"$nama\" berhasil dihapus");
    }
}
