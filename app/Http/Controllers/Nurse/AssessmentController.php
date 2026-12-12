<?php

namespace App\Http\Controllers\Nurse;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AssessmentController extends Controller
{
    public function index()
    {
        $assessments = Assessment::with(['patient', 'assessor'])
            ->latest('assessment_date')
            ->get();

        return view('nurse.assessments.index', compact('assessments'));
    }

    public function create()
    {
        $patients = Patient::orderBy('pseudonym')->get();

        return view('nurse.assessments.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'assessment_date' => 'required|date',
            'assessment_type' => [
            'required',
            'string',
            'max:50',
            'regex:/^(baseline|implementation_[1-9][0-9]*|final_evaluation)$/',
        ],
            'findings' => 'required|string|max:5000',
            'recommendations' => 'nullable|string|max:5000',
            'evaluation' => 'nullable|string|max:5000',
        ]);

        $validated['assessor_id'] = auth()->id();

        Assessment::create($validated);

        return redirect()
            ->route('nurse.assessments.index')
            ->with('success', 'Assessment berhasil disimpan.');
    }
}