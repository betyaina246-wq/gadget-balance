<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\ScreenTimeLog;
use App\Models\SleepLog;
use App\Models\MoodLog;
use App\Models\Assessment;

class MonitoringController extends Controller
{
    public function index()
    {
        $patients = Patient::with('parent')->latest()->get();

        $patientIds = $patients->pluck('id');

        $totalScreenLogs = ScreenTimeLog::whereIn('patient_id', $patientIds)->count();

        $totalSleepLogs = SleepLog::whereIn('patient_id', $patientIds)->count();

        $totalMoodLogs = MoodLog::whereIn('patient_id', $patientIds)->count();

        $totalAssessments = Assessment::whereIn('patient_id', $patientIds)->count();

        $latestAssessments = Assessment::with(['patient', 'assessor'])
            ->whereIn('patient_id', $patientIds)
            ->latest('assessment_date')
            ->take(5)
            ->get();

        return view('nurse.monitoring.index', compact(
            'patients',
            'totalScreenLogs',
            'totalSleepLogs',
            'totalMoodLogs',
            'totalAssessments',
            'latestAssessments'
        ));
    }

    public function show(Patient $patient)
    {
        $screenLogs = ScreenTimeLog::where('patient_id', $patient->id)
            ->latest('log_date')
            ->take(10)
            ->get();

        $sleepLogs = SleepLog::where('patient_id', $patient->id)
            ->latest('log_date')
            ->take(10)
            ->get();

        $moodLogs = MoodLog::where('patient_id', $patient->id)
            ->latest('log_date')
            ->take(10)
            ->get();

        $assessments = Assessment::with('assessor')
            ->where('patient_id', $patient->id)
            ->latest('assessment_date')
            ->get();

        return view('nurse.monitoring.show', compact(
            'patient',
            'screenLogs',
            'sleepLogs',
            'moodLogs',
            'assessments'
        ));
    }
}
