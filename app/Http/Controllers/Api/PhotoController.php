<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class PhotoController extends Controller
{
    public function index(Request $request)
    {
        $query = Photo::with(['activity.division', 'uploader'])
            ->whereHas('activity', function ($q) use ($request) {
                if ($request->user()->role === 'pengguna') {
                    $q->approved();
                }
            });

        if ($request->has('activity_id')) {
            $query->where('activity_id', $request->activity_id);
        }

        if ($request->has('division_id')) {
            $query->whereHas('activity', function ($q) use ($request) {
                $q->where('division_id', $request->division_id);
            });
        }

        $photos = $query->orderBy('created_at', 'desc')->paginate(20);

        return response()->json($photos);
    }

    public function store(Request $request, Activity $activity)
    {
        $request->validate([
            'photos' => 'required|array|max:10',
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $uploadedPhotos = [];

        foreach ($request->file('photos') as $file) {
            $filename = Str::uuid() . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('photos', $filename, 'public');
            
            $photo = Photo::create([
                'activity_id' => $activity->id,
                'filename' => $filename,
                'original_name' => $file->getClientOriginalName(),
                'path' => $path,
                'url' => Storage::url($path),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'uploaded_by' => $request->user()->id,
            ]);

            $uploadedPhotos[] = $photo;
        }

        return response()->json([
            'message' => 'Photos uploaded successfully',
            'photos' => $uploadedPhotos
        ], Response::HTTP_CREATED);
    }

    public function show(Photo $photo)
    {
        $photo->load(['activity.division', 'uploader']);

        return response()->json($photo);
    }

    public function destroy(Photo $photo)
    {
        // Hanya uploader atau admin yang bisa menghapus
        if ($photo->uploaded_by !== auth()->id() && !auth()->user()->isAdmin()) {
            return response()->json([
                'message' => 'Unauthorized'
            ], Response::HTTP_FORBIDDEN);
        }

        // Hapus file dari storage
        Storage::disk('public')->delete($photo->path);

        // Hapus record dari database
        $photo->delete();

        return response()->json([
            'message' => 'Photo deleted successfully'
        ]);
    }

    public function gallery(Request $request)
    {
        $query = Photo::with(['activity.division'])
            ->whereHas('activity', function ($q) use ($request) {
                $q->approved(); // Hanya foto dari kegiatan yang disetujui
                
                if ($request->has('division_id')) {
                    $q->where('division_id', $request->division_id);
                }
            });

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('activity', function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $photos = $query->orderBy('created_at', 'desc')->paginate(24);

        return response()->json($photos);
    }
}