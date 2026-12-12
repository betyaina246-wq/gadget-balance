<?php

namespace App\Http\Controllers\Ars;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::with('creator')
            ->orderBy('activity_date')
            ->orderBy('start_time')
            ->get();

        return view('ars.activities.index', compact('activities'));
    }

    public function create()
    {
        return view('ars.activities.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'activity_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'activity_type' => [
            'required',
            'string',
            'max:50',
            'regex:/^(implementation_[1-9][0-9]*|other)$/',
        ],
            'location' => 'nullable|string|max:255',
        ]);

        $validated['created_by'] = auth()->id();

        Activity::create($validated);

        return redirect()
            ->route('ars.activities.index')
            ->with('success', 'Jadwal kegiatan berhasil ditambahkan.');
    }

    public function edit(Activity $activity)
    {
        return view('ars.activities.edit', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'activity_date' => 'required|date',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'activity_type' => [
            'required',
            'string',
            'max:50',
            'regex:/^(implementation_[1-9][0-9]*|other)$/',
        ],
            'location' => 'nullable|string|max:255',
        ]);

        $activity->update($validated);

        return redirect()
            ->route('ars.activities.index')
            ->with('success', 'Jadwal kegiatan berhasil diperbarui.');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();

        return redirect()
            ->route('ars.activities.index')
            ->with('success', 'Jadwal kegiatan berhasil dihapus.');
    }
}   
