<?php

use App\Http\Controllers\Nurse\ReportController;
use App\Http\Controllers\Nurse\MonitoringController;
use App\Http\Controllers\Parent\MonitoringController as ParentMonitoringController;
use App\Http\Controllers\Ars\ActivityController;
use App\Http\Controllers\Pharmacy\EducationController as PharmacyEducationController;
use App\Http\Controllers\Parent\EducationController as ParentEducationController;
use App\Http\Controllers\Nurse\AssessmentController;
use App\Http\Controllers\Parent\MoodController;
use App\Http\Controllers\Parent\SleepController;
use App\Http\Controllers\Parent\ScreenTimeController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

// Halaman awal
Route::get('/', function () {
    return redirect('/login');
});

// Pengalihan dashboard berdasarkan role
Route::get('/dashboard', function () {

    $role = auth()->user()->role;

    return match ($role) {
        'admin' => redirect()->route('admin.dashboard'),
        'parent' => redirect()->route('parent.dashboard'),
        'nurse' => redirect()->route('nurse.dashboard'),
        'pharmacy' => redirect()->route('pharmacy.dashboard'),
        'ars' => redirect()->route('ars.dashboard'),
        default => abort(403),
    };

})->middleware('auth')->name('dashboard');

// Dashboard Admin
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return view('dashboard');
    })->name('admin.dashboard');
});

// Dashboard Parent
Route::middleware(['auth', 'role:parent'])
    ->prefix('parent')
    ->name('parent.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('parent.dashboard');
        })->name('dashboard');

        Route::get('/screen-time', [ScreenTimeController::class, 'index'])
            ->name('screen-time.index');

        Route::get('/screen-time/create', [ScreenTimeController::class, 'create'])
            ->name('screen-time.create');

        Route::post('/screen-time', [ScreenTimeController::class, 'store'])
            ->name('screen-time.store');

        Route::get('/sleep', [SleepController::class, 'index'])
            ->name('sleep.index');

        Route::get('/sleep/create', [SleepController::class, 'create'])
            ->name('sleep.create');

        Route::post('/sleep', [SleepController::class, 'store'])
            ->name('sleep.store');

        Route::get('/mood', [MoodController::class, 'index'])
            ->name('mood.index');

        Route::get('/mood/create', [MoodController::class, 'create'])
            ->name('mood.create');

        Route::post('/mood', [MoodController::class, 'store'])
            ->name('mood.store');

        Route::get('/education', [ParentEducationController::class, 'index'])
            ->name('education.index');

        Route::get('/education/{educationContent}/download',
            [ParentEducationController::class, 'download']
        )->name('education.download');

        Route::get('/monitoring', [ParentMonitoringController::class, 'index'])
            ->name('monitoring.index');
    });

// Dashboard Nurse
Route::middleware(['auth', 'role:nurse'])
    ->prefix('nurse')
    ->name('nurse.')
    ->group(function () {
        Route::get('/dashboard', function () {
            return view('nurse.dashboard');
        })->name('dashboard');

        Route::resource('assessments', AssessmentController::class)
            ->only(['index', 'create', 'store']);

        Route::get('/monitoring', [MonitoringController::class, 'index'])
            ->name('monitoring.index');

        Route::get('/monitoring/{patient}', [MonitoringController::class, 'show'])
            ->name('monitoring.show');

        Route::get('/reports', [ReportController::class, 'index'])
            ->name('reports.index');

        Route::get('/reports/{patient}', [ReportController::class, 'show'])
            ->name('reports.show');

        Route::get('/reports/{patient}/pdf', [ReportController::class, 'download'])
            ->name('reports.pdf');
    });

// Dashboard Pharmacy
Route::middleware(['auth', 'role:pharmacy'])
    ->prefix('pharmacy')
    ->name('pharmacy.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('pharmacy.dashboard');
        })->name('dashboard');

        Route::resource('education', PharmacyEducationController::class)
            ->parameters(['education' => 'educationContent'])
            ->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);

        Route::get('/education/{educationContent}/download',
            [PharmacyEducationController::class, 'download']
            )->name('education.download');

    });

// Dashboard ARS
Route::middleware(['auth', 'role:ars'])
    ->prefix('ars')
    ->name('ars.')
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('ars.dashboard');
        })->name('dashboard');

        Route::resource('activities', ActivityController::class)
            ->except(['show']);

    });

// Pengelolaan akun pengguna oleh Admin
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('patients', PatientController::class)->except(['show']);
    });

// Pengaturan Profil Pengguna
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
