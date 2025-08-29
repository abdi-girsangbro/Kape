<?php

namespace App\Policies;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ActivityPolicy
{
    /**
     * Perform pre-authorization checks.
     *
     * @param  \App\Models\User  $user
     * @param  string  $ability
     * @return bool|null
     */
    public function before(User $user, string $ability)
    {
        if ($user->isAdmin()) {
            return true;
        }
    }

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function viewAny(User $user)
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Activity  $activity
     * @return bool
     */
    public function view(User $user, Activity $activity)
    {
        return true;
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return bool
     */
    public function create(User $user)
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Activity  $activity
     * @return bool
     */
    public function update(User $user, Activity $activity)
    {
        // Hanya admin atau pembuat kegiatan yang bisa mengedit
        return $user->id === $activity->created_by;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Activity  $activity
     * @return bool
     */
    public function delete(User $user, Activity $activity)
    {
        // Hanya admin atau pembuat kegiatan yang bisa menghapus
        return $user->id === $activity->created_by;
    }

    public function addPhoto(User $user, Activity $activity)
    {
        // Aturan #1: Foto tidak bisa ditambah jika kegiatan masih 'Terjadwal' atau 'Dibatalkan'.
        $isRunnable = in_array($activity->display_status, ['Berlangsung', 'Selesai']);
        if (!$isRunnable) {
            return false;
        }

        // Aturan #2: Admin bisa menambah foto ke kegiatan mana pun (yang memenuhi Aturan #1).
        if ($user->role === 'admin') {
            return true;
        }

        // Aturan #3: Pengguna biasa hanya bisa menambah foto ke kegiatan di divisinya sendiri.
        return $user->division_id == $activity->division_id;
    }
}