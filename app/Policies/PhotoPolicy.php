<?php

namespace App\Policies;

use App\Models\Photo;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PhotoPolicy
{
    public function before(User $user, string $ability)
    {
        if ($user->isAdmin()) {
            return true;
        }
    }

    public function delete(User $user, Photo $photo): bool
{
    // Izinkan hapus jika:
    // 1. Pengguna adalah admin, ATAU
    // 2. Pengguna adalah orang yang membuat kegiatan dari foto tersebut.
    return $user->role === 'admin' || $user->id === $photo->activity->created_by;
}
}