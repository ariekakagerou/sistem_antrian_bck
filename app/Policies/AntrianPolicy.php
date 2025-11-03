<?php

namespace App\Policies;

use App\Models\Antrian;
use App\Models\User;

class AntrianPolicy
{
    /**
     * Determine if the user can view any antrian.
     */
    public function viewAny(User $user): bool
    {
        return true; // Semua user yang login bisa lihat antrian
    }

    /**
     * Determine if the user can view the antrian.
     */
    public function view(User $user, Antrian $antrian): bool
    {
        return true; // Semua user yang login bisa lihat detail antrian
    }

    /**
     * Determine if the user can create antrian.
     */
    public function create(User $user): bool
    {
        return $user->role === 'patient' || $user->role === 'pasien';
    }

    /**
     * Determine if the user can update the antrian.
     */
    public function update(User $user, Antrian $antrian): bool
    {
        // Hanya petugas/admin yang bisa update antrian
        return in_array($user->role, ['petugas', 'admin']);
    }

    /**
     * Determine if the user can delete the antrian.
     */
    public function delete(User $user, Antrian $antrian): bool
    {
        // Hanya admin yang bisa delete
        return $user->role === 'admin';
    }

    /**
     * Determine if the user can panggil antrian.
     */
    public function panggil(User $user, Antrian $antrian): bool
    {
        return in_array($user->role, ['petugas', 'admin']);
    }

    /**
     * Determine if the user can selesai antrian.
     */
    public function selesai(User $user, Antrian $antrian): bool
    {
        return in_array($user->role, ['petugas', 'admin']);
    }

    /**
     * Determine if the user can cancel antrian.
     */
    public function cancel(User $user, Antrian $antrian): bool
    {
        // Pasien bisa cancel antrian mereka sendiri jika masih menunggu
        if (($user->role === 'patient' || $user->role === 'pasien') && $antrian->status === 'menunggu') {
            return true;
        }
        
        // Petugas/admin bisa cancel antrian di loket mereka
        return in_array($user->role, ['petugas', 'admin']);
    }
}

