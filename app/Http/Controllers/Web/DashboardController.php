<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Division;
use App\Models\Photo;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // JIKA PENGGUNA ADALAH ADMIN, TAMPILKAN DASHBOARD ADMIN
        if ($user->isAdmin()) {
            // ... (Logika dashboard admin Anda tidak berubah)
            $baseQuery = Activity::query();
            $stats = [
                'total_activities' => (clone $baseQuery)->count(),
                'approved_activities' => Activity::approved()->count(),
                'pending_activities' => Activity::pending()->count(),
                'rejected_activities' => Activity::rejected()->count(),
            ];
            $monthlyDataArray = [];
            for ($month = 1; $month <= 12; $month++) {
                $count = (clone $baseQuery)->whereYear('date', now()->year)->whereMonth('date', $month)->count();
                $monthlyDataArray[] = ['month' => Carbon::create(null, $month)->format('M'), 'count' => $count];
            }
            $monthlyData = collect($monthlyDataArray);
            $activitiesForStatus = (clone $baseQuery)->get();
            $statusCounts = $activitiesForStatus->groupBy('display_status')->map->count();
            $statusData = collect(['Terjadwal' => $statusCounts->get('Terjadwal', 0), 'Berlangsung' => $statusCounts->get('Berlangsung', 0), 'Selesai' => $statusCounts->get('Selesai', 0), 'Dibatalkan' => $statusCounts->get('Dibatalkan', 0)]);
            $recentActivities = (clone $baseQuery)->latest()->take(5)->get();
            $upcomingActivities = (clone $baseQuery)->where('date', '>=', today())->oldest('date')->take(5)->get();

            return view('dashboard.index', compact('stats', 'monthlyData', 'statusData', 'recentActivities', 'upcomingActivities'));
        }

        // JIKA PENGGUNA BIASA, TAMPILKAN DASHBOARD PENGGUNA
        $baseUserQuery = Activity::approved();

        $stats = [
            'total_kegiatan' => (clone $baseUserQuery)->count(),
            'sedang_berlangsung' => (clone $baseUserQuery)->whereDate('date', today())->count(),
            'selesai' => (clone $baseUserQuery)->where('date', '<', today())->count(),
            'total_foto' => Photo::count(),
        ];

        $ongoingActivities = (clone $baseUserQuery)->whereDate('date', today())->with('division', 'photos')->get();
        
        // MODIFIKASI: Menghapus batasan ->take(5)
        $upcomingActivities = (clone $baseUserQuery)->where('date', '>', today())->orderBy('date', 'asc')->get();
        $completedActivities = (clone $baseUserQuery)->where('date', '<', today())->orderBy('date', 'desc')->get();

        return view('dashboard.user', compact(
            'stats',
            'ongoingActivities',
            'upcomingActivities',
            'completedActivities'
        ));
    }
}