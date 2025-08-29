<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ActivityController extends Controller
{
    public function index(Request $request)
    {
        $query = Activity::with(['division', 'creator', 'approver', 'photos']);

        // Filter berdasarkan approval status untuk pengguna biasa
        if ($request->user()->role === 'pengguna') {
            $query->approved();
        }

        // Apply filters
        if ($request->has('division_id')) {
            $query->byDivision($request->division_id);
        }

        if ($request->has('type')) {
            $query->byType($request->type);
        }

        if ($request->has('status')) {
            $query->byStatus($request->status);
        }

        if ($request->has('approval_status') && $request->user()->isAdmin()) {
            $query->where('approval_status', $request->approval_status);
        }

        if ($request->has('date_from') && $request->has('date_to')) {
            $query->dateRange($request->date_from, $request->date_to);
        }

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhereHas('division', function ($dq) use ($search) {
                      $dq->where('name', 'like', "%{$search}%");
                  });
            });
        }

        $activities = $query->orderBy('date', 'desc')->paginate(15);

        return response()->json($activities);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'time' => 'required|date_format:H:i',
            'division_id' => 'required|exists:divisions,id',
            'type' => 'required|in:Rapat,Kunjungan,Aksi Lapangan,Pelatihan,Koordinasi',
            'location' => 'required|string|max:255',
            'participants' => 'array',
            'participants.*' => 'string',
        ]);

        $activity = Activity::create([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'time' => $request->time,
            'division_id' => $request->division_id,
            'type' => $request->type,
            'location' => $request->location,
            'participants' => $request->participants ?? [],
            'created_by' => $request->user()->id,
            'approval_status' => $request->user()->isAdmin() ? 'approved' : 'pending',
            'approved_by' => $request->user()->isAdmin() ? $request->user()->id : null,
            'approved_at' => $request->user()->isAdmin() ? now() : null,
        ]);

        $activity->load(['division', 'creator', 'approver']);

        return response()->json([
            'message' => $request->user()->isAdmin() 
                ? 'Activity created successfully' 
                : 'Activity submitted for approval',
            'activity' => $activity
        ], Response::HTTP_CREATED);
    }

    public function show(Activity $activity)
    {
        $activity->load(['division', 'creator', 'approver', 'photos']);

        return response()->json($activity);
    }

    public function update(Request $request, Activity $activity)
    {
        $this->authorize('update', $activity);

        $request->validate([
            'title' => 'sometimes|string|max:255',
            'description' => 'sometimes|string',
            'date' => 'sometimes|date',
            'time' => 'sometimes|date_format:H:i',
            'division_id' => 'sometimes|exists:divisions,id',
            'type' => 'sometimes|in:Rapat,Kunjungan,Aksi Lapangan,Pelatihan,Koordinasi',
            'status' => 'sometimes|in:Terjadwal,Berlangsung,Selesai,Dibatalkan',
            'location' => 'sometimes|string|max:255',
            'participants' => 'sometimes|array',
            'participants.*' => 'string',
        ]);

        $activity->update($request->only([
            'title', 'description', 'date', 'time', 'division_id', 
            'type', 'status', 'location', 'participants'
        ]));

        $activity->load(['division', 'creator', 'approver']);

        return response()->json([
            'message' => 'Activity updated successfully',
            'activity' => $activity
        ]);
    }

    public function destroy(Activity $activity)
    {
        $this->authorize('delete', $activity);

        $activity->delete();

        return response()->json([
            'message' => 'Activity deleted successfully'
        ]);
    }

    public function approve(Request $request, Activity $activity)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], Response::HTTP_FORBIDDEN);
        }

        if ($activity->isApproved()) {
            return response()->json([
                'message' => 'Activity is already approved'
            ], Response::HTTP_BAD_REQUEST);
        }

        $activity->approve($request->user());

        return response()->json([
            'message' => 'Activity approved successfully',
            'activity' => $activity->load(['division', 'creator', 'approver'])
        ]);
    }

    public function reject(Request $request, Activity $activity)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], Response::HTTP_FORBIDDEN);
        }

        $request->validate([
            'reason' => 'required|string|max:500'
        ]);

        if ($activity->isRejected()) {
            return response()->json([
                'message' => 'Activity is already rejected'
            ], Response::HTTP_BAD_REQUEST);
        }

        $activity->reject($request->user(), $request->reason);

        return response()->json([
            'message' => 'Activity rejected successfully',
            'activity' => $activity->load(['division', 'creator', 'approver'])
        ]);
    }

    public function stats(Request $request)
    {
        $query = Activity::query();

        // Filter berdasarkan role
        if ($request->user()->role === 'pengguna') {
            $query->approved();
        }

        $stats = [
            'total_activities' => $query->count(),
            'approved_activities' => Activity::approved()->count(),
            'pending_activities' => Activity::pending()->count(),
            'rejected_activities' => Activity::rejected()->count(),
            'activities_by_status' => [
                'Terjadwal' => $query->clone()->byStatus('Terjadwal')->count(),
                'Berlangsung' => $query->clone()->byStatus('Berlangsung')->count(),
                'Selesai' => $query->clone()->byStatus('Selesai')->count(),
                'Dibatalkan' => $query->clone()->byStatus('Dibatalkan')->count(),
            ],
            'activities_by_type' => [
                'Rapat' => $query->clone()->byType('Rapat')->count(),
                'Kunjungan' => $query->clone()->byType('Kunjungan')->count(),
                'Aksi Lapangan' => $query->clone()->byType('Aksi Lapangan')->count(),
                'Pelatihan' => $query->clone()->byType('Pelatihan')->count(),
                'Koordinasi' => $query->clone()->byType('Koordinasi')->count(),
            ]
        ];

        return response()->json($stats);
    }
}