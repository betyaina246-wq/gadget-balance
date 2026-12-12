<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\ScreenTimeLog;
use Illuminate\Http\Request;

class ScreenTimeController extends Controller
{
    public function index()
    {
        $patient = Patient::where('parent_id', auth()->id())
            ->firstOrFail();

        $logs = ScreenTimeLog::where('patient_id', $patient->id)
            ->latest('log_date')
            ->get();

        return view('parent.screen-time.index', compact(
            'patient',
            'logs'
        ));
    }

    public function create()
    {
        $patient = Patient::where('parent_id', auth()->id())
            ->firstOrFail();

        return view('parent.screen-time.create', compact('patient'));
    }

    public function store(Request $request)
    {
        $patient = Patient::where('parent_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'log_date' => 'required|date',
            'duration_minutes' => 'required|integer|min:1|max:1440',
            'device_type' => 'required|string|max:100',
            'activity' => 'required|string|max:255',
            'notes' => 'nullable|string|max:1000',
        ]);

        $validated['patient_id'] = $patient->id;

        ScreenTimeLog::create($validated);

        return redirect()
            ->route('parent.screen-time.index')
            ->with('success', 'Catatan screen time berhasil disimpan.');
    }
}
