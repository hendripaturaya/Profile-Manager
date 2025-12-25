<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    /**
     * ADMIN boleh hapus user lain
     * USER hanya boleh hapus dirinya sendiri
     */
    public function delete(User $authUser, User $targetUser): bool
    {
        // Admin boleh hapus siapa saja
        if ($authUser->role === 'admin') {
            return true;
        }

        // User biasa hanya boleh hapus dirinya sendiri
        return $authUser->id === $targetUser->id;
    }

    /**
     * Update profil
     */
    public function update(User $authUser, User $targetUser): bool
    {
        if ($authUser->role === 'admin') {
            return true;
        }

        return $authUser->id === $targetUser->id;
    }

    /**
     * Lihat profil user lain (read-only)
     */
    public function view(User $authUser, User $targetUser): bool
    {
        return true;
    }
}
