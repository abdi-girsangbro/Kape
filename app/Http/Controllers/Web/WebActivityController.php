<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\Division;
use Illuminate\Http\Request;
use App\Models\Photo;
use Illuminate\Support\Facades\Storage;

class WebActivityController extends Controller
{
    public function index(Request $request)
    {
        $layout = auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app';
        $query = Activity::with(['division', 'creator'])->latest();

        if (!auth()->user()->isAdmin()) {
            $query->approved();
        }

        // --- LOGIKA PENCARIAN & FILTER ---
        $query->when($request->filled('search'), function ($q) use ($request) {
            $search = $request->search;
            return $q->where(function ($subq) use ($search) {
                $subq->where('title', 'like', "%{$search}%")
                     ->orWhere('description', 'like', "%{$search}%");
            });
        });
        $query->when($request->filled('division_id'), fn($q) => $q->where('division_id', $request->division_id));
        if ($request->filled('status') && $request->status !== '') {
            $status = $request->status;
            $query->where(function ($q) use ($status) {
                if ($status === 'Berlangsung') {
                    $q->whereDate('date', today())->whereNotIn('status', ['Dibatalkan', 'Selesai']);
                } elseif ($status === 'Selesai') {
                    $q->where(function ($subq) {
                        $subq->whereDate('date', '<', today())->orWhere('status', 'Selesai');
                    })->where('status', '!=', 'Dibatalkan');
                } elseif ($status === 'Terjadwal') {
                    $q->whereDate('date', '>', today())->whereNotIn('status', ['Dibatalkan', 'Selesai']);
                } elseif ($status === 'Dibatalkan') {
                    $q->where('status', 'Dibatalkan');
                }
            });
        }

        $activities = $query->paginate(10)->withQueryString();
        $divisions = Division::all();

        return view('activities.index', compact('activities', 'divisions', 'layout'));
    }

    public function show(Activity $activity)
    {
        $layout = auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app';
        $activity->load(['division', 'creator', 'approver', 'photos.uploader']);
        return view('activities.show', compact('activity', 'layout'));
    }

    public function create()
    {
        $layout = auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app';
        $divisions = Division::where('is_active', true)->get();
        return view('activities.create', compact('divisions', 'layout'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'nullable|required_if:is_until_finished,false|after:start_time',
            'is_until_finished' => 'nullable|boolean',
            'division_id' => 'required|exists:divisions,id',
            'type' => 'required|string|max:255',
            'type_other' => 'required_if:type,Lainnya|nullable|string|max:255',
            'location' => 'required|string|max:255',
            'participants' => 'nullable|array',
        ]);

        $type = $validated['type'] === 'Lainnya' && !empty($validated['type_other']) ? $validated['type_other'] : $validated['type'];
        $participants = array_filter($request->input('participants', []));

        Activity::create([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->boolean('is_until_finished') ? null : $request->end_time,
            'division_id' => $request->division_id,
            'type' => $type,
            'location' => $request->location,
            'participants' => array_values($participants),
            'created_by' => auth()->id(),
            'approval_status' => auth()->user()->isAdmin() ? 'approved' : 'pending',
            'approved_by' => auth()->user()->isAdmin() ? auth()->id() : null,
            'approved_at' => auth()->user()->isAdmin() ? now() : null,
        ]);

        $message = auth()->user()->isAdmin() ? 'Kegiatan berhasil ditambahkan!' : 'Kegiatan berhasil diajukan!';
        return redirect()->route('activities.index')->with('success', $message);
    }

    /**
     * Menampilkan formulir untuk mengedit kegiatan.
     */
    public function edit(Activity $activity)
    {
        $this->authorize('update', $activity);
        $layout = auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app';
        $divisions = Division::where('is_active', true)->get();
        return view('activities.edit', compact('activity', 'divisions', 'layout'));
    }

    public function update(Request $request, Activity $activity)
    {
        $this->authorize('update', $activity);
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'date' => 'required|date',
            'start_time' => 'required',
            'end_time' => 'nullable|required_if:is_until_finished,false|after:start_time',
            'is_until_finished' => 'nullable|boolean',
            'division_id' => 'required|exists:divisions,id',
            'type' => 'required|string|max:255',
            'type_other' => 'required_if:type,Lainnya|nullable|string|max:255',
            'status' => 'required|in:Terjadwal,Berlangsung,Selesai,Dibatalkan',
            'location' => 'required|string|max:255',
            'participants' => 'nullable|array',
        ]);

        $type = $validated['type'] === 'Lainnya' && !empty($validated['type_other']) ? $validated['type_other'] : $validated['type'];
        $participants = array_filter($request->input('participants', []));

        $activity->update([
            'title' => $request->title,
            'description' => $request->description,
            'date' => $request->date,
            'start_time' => $request->start_time,
            'end_time' => $request->boolean('is_until_finished') ? null : $request->end_time,
            'division_id' => $request->division_id,
            'type' => $type,
            'status' => $request->status,
            'location' => $request->location,
            'participants' => array_values($participants),
        ]);

        return redirect()->route('activities.index')->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Activity $activity)
    {
        $this->authorize('delete', $activity);
        $activity->delete();
        return redirect()->route('activities.index')->with('success', 'Kegiatan berhasil dihapus!');
    }

    public function calendar(Request $request)
    {
        $layout = auth()->user()->isAdmin() ? 'layouts.admin' : 'layouts.app';
        $year = $request->get('year', now()->year);
        $month = $request->get('month', now()->month);
        $query = Activity::with(['division']);

        if (!auth()->user()->isAdmin()) {
            $query->approved();
        }

        $monthlyActivities = (clone $query)->whereYear('date', $year)->whereMonth('date', $month)->orderBy('date', 'asc')->get();
        $activitiesByDate = $monthlyActivities->groupBy(fn($activity) => $activity->date->format('Y-m-d'));
        
        $divisions = Division::where('is_active', true)->get();

        return view('activities.calendar', [
            'layout' => $layout,
            'activitiesByDate' => $activitiesByDate,
            'monthlyActivities' => $monthlyActivities,
            'year' => $year,
            'month' => $month,
            'divisions' => $divisions,
        ]);
    }
    
    public function storePhoto(Request $request, Activity $activity)
    {
        $this->authorize('addPhoto', $activity);
        $request->validate([
            'photos' => 'required|array|max:10',
            'photos.*' => 'required|image|mimes:jpeg,png,jpg,gif|max:10240'
        ]);

        foreach ($request->file('photos') as $file) {
            $path = $file->store('photos', 'public');
            Photo::create([
                'activity_id' => $activity->id,
                'path' => $path,
                'filename' => basename($path),
                'original_name' => $file->getClientOriginalName(),
                'size' => $file->getSize(),
                'mime_type' => $file->getMimeType(),
                'url' => Storage::url($path),
                'uploaded_by' => auth()->id(),
            ]);
        }

        return back()->with('success', 'Foto berhasil diunggah!');
    }

    public function destroyPhoto(Photo $photo)
    {
        $this->authorize('delete', $photo);
        Storage::disk('public')->delete($photo->path);
        $photo->delete();
        return back()->with('success', 'Foto berhasil dihapus!');
    }
}