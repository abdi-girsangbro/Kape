<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Photo;
use App\Models\Division;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    public function index(Request $request)
    {
        $query = Photo::with(['activity.division'])
            ->whereHas('activity', function ($q) {
                $q->approved(); // Hanya foto dari kegiatan yang disetujui
            });

        // Apply filters
        if ($request->filled('division_id')) {
            $query->whereHas('activity', function ($q) use ($request) {
                $q->where('division_id', $request->division_id);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('activity', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $photos = $query->orderBy('created_at', 'desc')->paginate(24);
        $divisions = Division::where('is_active', true)->get();

        // Group photos by activity
        $photosByActivity = $query->clone()
            ->get()
            ->groupBy('activity_id')
            ->map(function($photos) {
                return [
                    'activity' => $photos->first()->activity,
                    'photos' => $photos
                ];
            });

        return view('gallery.index', compact('photos', 'divisions', 'photosByActivity'));
    }

    public function show(Photo $photo)
    {
        $photo->load(['activity.division', 'uploader']);
        
        return view('gallery.show', compact('photo'));
    }
}