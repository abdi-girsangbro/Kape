<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ApprovalController extends Controller
{
    /**
     * Menampilkan halaman persetujuan dengan semua data yang dibutuhkan.
     */
    public function index()
    {
        // 1. Mengambil statistik untuk kartu di bagian atas
        $stats = [
            'pending' => Activity::pending()->count(),
            'approved' => Activity::approved()->count(),
            'rejected' => Activity::rejected()->count(),
        ];

        // 2. Mengambil daftar kegiatan untuk setiap kolom
        $pending_activities = Activity::with(['creator', 'division'])
            ->pending()
            ->latest()
            ->get();

        $approved_activities = Activity::with('division')
            ->approved()
            ->latest('approved_at')
            ->take(10)
            ->get();

        $rejected_activities = Activity::with('division')
            ->rejected()
            ->latest('approved_at') // `approved_at` juga mencatat waktu ditolak
            ->take(10)
            ->get();

        // 3. Mengirim semua data ke view
        return view('approval.index', compact(
            'stats', 
            'pending_activities', 
            'approved_activities', 
            'rejected_activities'
        ));
    }

    /**
     * Menyetujui sebuah kegiatan.
     */
    public function approve(Activity $activity)
    {
        $activity->approve();
        return back()->with('success', 'Kegiatan berhasil disetujui.');
    }

    /**
     * Menolak sebuah kegiatan.
     */
    public function reject(Request $request, Activity $activity)
    {
        // Anda bisa menambahkan logika untuk menyimpan alasan penolakan dari pop-up di sini
        $reason = $request->input('reason', 'Tidak ada alasan spesifik.');
        $activity->reject($reason);
        return back()->with('success', 'Kegiatan berhasil ditolak.');
    }
}