<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\SleepLog;
use Carbon\Carbon;
use Illuminate\Http\Request;

class SleepController extends Controller
{
    public function index()
    {
        $patient = Patient::where('parent_id', auth()->id())
            ->firstOrFail();

        $logs = SleepLog::where('patient_id', $patient->id)
            ->latest('log_date')
            ->get();

        return view('parent.sleep.index', compact(
            'patient',
            'logs'
        ));
    }

    public function create()
    {
        $patient = Patient::where('parent_id', auth()->id())
            ->firstOrFail();

        return view('parent.sleep.create', compact('patient'));
    }

    public function store(Request $request)
    {
        $patient = Patient::where('parent_id', auth()->id())
            ->firstOrFail();

        $validated = $request->validate([
            'log_date' => 'required|date',
            'sleep_start' => 'required|date_format:H:i',
            'wake_up' => 'required|date_format:H:i',
            'notes' => 'nullable|string|max:1000',
        ]);

        $sleepStart = Carbon::parse(
            $validated['log_date'] . ' ' . $validated['sleep_start']
        );

        $wakeUp = Carbon::parse(
            $validated['log_date'] . ' ' . $validated['wake_up']
        );

        // Jika jam bangun lebih awal, berarti anak bangun keesokan harinya.
        if ($wakeUp->lessThanOrEqualTo($sleepStart)) {
            $wakeUp->addDay();
        }

        $validated['duration_minutes'] = $sleepStart->diffInMinutes($wakeUp);
        $validated['patient_id'] = $patient->id;

        SleepLog::create($validated);

        return redirect()
            ->route('parent.sleep.index')
            ->with('success', 'Catatan tidur berhasil disimpan.');
    }
}
