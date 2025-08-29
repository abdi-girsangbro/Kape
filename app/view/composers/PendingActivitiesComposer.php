<?php

namespace App\View\Composers;

use App\Models\Activity;
use Illuminate\View\View;

class PendingActivitiesComposer
{
    /**
     * Bind data to the view.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        // Hanya hitung jika pengguna adalah admin
        if (auth()->check() && auth()->user()->role === 'admin') {
            $pendingCount = Activity::pending()->count();
        } else {
            $pendingCount = 0;
        }

        // Kirim data tersebut ke view dengan nama variabel 'pending_activities_count'
        $view->with('pending_activities_count', $pendingCount);
    }
}