<?php

namespace App\Http\Controllers\Nurse;

use Barryvdh\DomPDF\Facade\Pdf;
use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\Assessment;
use App\Models\ScreenTimeLog;
use App\Models\SleepLog;
use App\Models\MoodLog;

class ReportController extends Controller
{
    public function index()
    {
        $patients = Patient::with('parent')
            ->withCount('assessments')
            ->orderBy('pseudonym')
            ->get();

        return view('nurse.reports.index', compact('patients'));
    }

    public function show(Patient $patient)
    {
        $assessments = Assessment::with('assessor')
            ->where('patient_id', $patient->id)
            ->orderBy('assessment_date')
            ->orderBy('id')
            ->get();

        $baseline = $assessments->firstWhere(
            'assessment_type',
            'baseline'
        );

        $screenLogs = ScreenTimeLog::where('patient_id', $patient->id)
            ->orderByDesc('log_date')
            ->take(10)
            ->get();

        $sleepLogs = SleepLog::where('patient_id', $patient->id)
            ->orderByDesc('log_date')
            ->take(10)
            ->get();

        $moodLogs = MoodLog::where('patient_id', $patient->id)
            ->orderByDesc('log_date')
            ->take(10)
            ->get();

        return view('nurse.reports.show', compact(
            'patient',
            'assessments',
            'baseline',
            'screenLogs',
            'sleepLogs',
            'moodLogs'
        ));
    }

        public function download(Patient $patient)
    {
        $patient->load('parent');

        $assessments = Assessment::with('assessor')
            ->where('patient_id', $patient->id)
            ->orderBy('assessment_date')
            ->orderBy('id')
            ->get();

        $screenLogs = ScreenTimeLog::where('patient_id', $patient->id)
            ->orderByDesc('log_date')
            ->get();

        $sleepLogs = SleepLog::where('patient_id', $patient->id)
            ->orderByDesc('log_date')
            ->get();

        $moodLogs = MoodLog::where('patient_id', $patient->id)
            ->orderByDesc('log_date')
            ->get();

        $pdf = Pdf::loadView('nurse.reports.pdf', compact(
            'patient',
            'assessments',
            'screenLogs',
            'sleepLogs',
            'moodLogs'
        ));

        $pdf->setPaper('a4', 'portrait');

        return $pdf->download('Laporan-Gadget-Balance-'.$patient->patient_code.'.pdf');
    }
}
