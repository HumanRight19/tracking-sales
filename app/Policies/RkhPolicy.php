<?php

namespace App\Policies;

use App\Models\Rkh;
use App\Models\User;

class RkhPolicy
{
    /**
     * User hanya boleh akses RKH miliknya sendiri
     */
    public function access(User $user, Rkh $rkh): bool
    {
        return $user->id === $rkh->id_user;
    }

    /**
     * Lihat list RKH
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Lihat detail RKH
     */
    public function view(User $user, Rkh $rkh): bool
    {
        return $user->id === $rkh->id_user;
    }

    /**
     * Buat RKH
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Update RKH
     */
    public function update(User $user, Rkh $rkh): bool
    {
        return $user->id === $rkh->id_user;
    }

    /**
     * Delete RKH
     */
    public function delete(User $user, Rkh $rkh): bool
    {
        return false;
    }
}