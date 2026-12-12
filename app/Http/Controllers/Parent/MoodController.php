<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\MoodLog;
use Illuminate\Http\Request;

class MoodController extends Controller
{
    public function index()
    {
        $patient = Patient::where('parent_id', auth()->id())
            ->firstOrFail();

        $logs = MoodLog::where('patient_id', $patient->id)
            ->latest('log_date')
            ->get();

        return view('parent.mood.index', compact(
            'patient',
            'logs'
        ));
    }

    public function create()
    {
        $patient = Patient::where('parent_id', auth()->id())
            ->firstOrFail();

        return view('parent.mood.create', compact('patient'));
    }

    public function store(Request $request)
    {
        $patient = Patient::where('parent_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'log_date' => 'required|date',
            'mood' => 'required|string|max:100',
            'behavior' => 'nullable|string|max:1000',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['patient_id'] = $patient->id;

        MoodLog::create($validated);

        return redirect()
            ->route('parent.mood.index')
            ->with('success', 'Catatan mood dan perilaku berhasil disimpan.');
    }
}
