<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\ScreenTimeLog;
use App\Models\SleepLog;
use App\Models\MoodLog;
use Carbon\Carbon;

class MonitoringController extends Controller
{
    public function index()
    {
        $patient = Patient::where('parent_id', auth()->id())->first();

        if (!$patient) {
            return view('parent.monitoring.index', [
                'patient' => null,
                'labels' => [],
                'screenData' => [],
                'sleepData' => [],
                'averageScreen' => 0,
                'averageSleep' => 0,
                'moods' => collect(),
            ]);
        }

        $startDate = Carbon::today()->subDays(6);
        $endDate = Carbon::today();

        $screenLogs = ScreenTimeLog::where('patient_id', $patient->id)
            ->whereBetween('log_date', [$startDate, $endDate])
            ->get()
            ->groupBy(fn ($log) => $log->log_date->format('Y-m-d'));

        $sleepLogs = SleepLog::where('patient_id', $patient->id)
            ->whereBetween('log_date', [$startDate, $endDate])
            ->get()
            ->groupBy(fn ($log) => $log->log_date->format('Y-m-d'));

        $labels = [];
        $screenData = [];
        $sleepData = [];
        $screenHasData = [];
        $sleepHasData = [];

        for ($i = 0; $i < 7; $i++) {
            $date = $startDate->copy()->addDays($i);
            $key = $date->format('Y-m-d');

            $labels[] = $date->format('d/m');

            $screenData[] = (int) ($screenLogs->get($key, collect())
                ->sum('duration_minutes'));

            $sleepData[] = (int) ($sleepLogs->get($key, collect())
                ->avg('duration_minutes') ?? 0);

            $screenHasData[] = $screenLogs->has($key);
            $sleepHasData[] = $sleepLogs->has($key);
        }

        $averageScreen = (int) round(
            $screenLogs->map(fn ($logs) => $logs->sum('duration_minutes'))
                ->avg() ?? 0
        );

        $averageSleep = (int) round(
            collect($sleepData)->filter(fn ($value) => $value > 0)->avg() ?? 0
        );

        $moods = MoodLog::where('patient_id', $patient->id)
            ->latest('log_date')
            ->latest('id')
            ->take(5)
            ->get();

        return view('parent.monitoring.index', compact(
            'patient',
            'labels',
            'screenData',
            'sleepData',
            'averageScreen',
            'averageSleep',
            'moods',
            'screenHasData',
            'sleepHasData'
        ));
    }
}
