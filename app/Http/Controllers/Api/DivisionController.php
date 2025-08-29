<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Division;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class DivisionController extends Controller
{
    public function index()
    {
        $divisions = Division::with(['activities' => function ($query) {
            $query->approved(); // Hanya hitung kegiatan yang disetujui
        }])
        ->where('is_active', true)
        ->get()
        ->map(function ($division) {
            return [
                'id' => $division->id,
                'name' => $division->name,
                'slug' => $division->slug,
                'color' => $division->color,
                'head' => $division->head,
                'description' => $division->description,
                'total_activities' => $division->activities->count(),
                'approved_activities' => $division->approved_activities,
            ];
        });

        return response()->json($divisions);
    }

    public function store(Request $request)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], Response::HTTP_FORBIDDEN);
        }

        $request->validate([
            'name' => 'required|string|max:255|unique:divisions',
            'color' => 'required|string|max:7',
            'head' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $division = Division::create($request->all());

        return response()->json([
            'message' => 'Division created successfully',
            'division' => $division
        ], Response::HTTP_CREATED);
    }

    public function show(Division $division)
    {
        $division->load(['activities' => function ($query) {
            $query->approved()->with(['creator', 'photos']);
        }]);

        return response()->json($division);
    }

    public function update(Request $request, Division $division)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], Response::HTTP_FORBIDDEN);
        }

        $request->validate([
            'name' => 'sometimes|string|max:255|unique:divisions,name,' . $division->id,
            'color' => 'sometimes|string|max:7',
            'head' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'is_active' => 'sometimes|boolean',
        ]);

        $division->update($request->all());

        return response()->json([
            'message' => 'Division updated successfully',
            'division' => $division
        ]);
    }

    public function destroy(Request $request, Division $division)
    {
        if (!$request->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], Response::HTTP_FORBIDDEN);
        }

        $division->delete();

        return response()->json([
            'message' => 'Division deleted successfully'
        ]);
    }
}