<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PatientController extends Controller
{
    // Menampilkan seluruh data anak
    public function index()
    {
        $patients = Patient::with('parent')->latest()->get();

        return view('admin.patients.index', compact('patients'));
    }

    // Menampilkan formulir tambah data anak
    public function create()
    {
        $parents = User::where('role', 'parent')
            ->orderBy('name')
            ->get();

        return view('admin.patients.create', compact('parents'));
    }

    // Menyimpan data anak
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_code' => 'required|string|max:255|unique:patients,patient_code',
            'pseudonym' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:18',
            'parent_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'parent'),
            ],
        ]);

        Patient::create($validated);

        return redirect()
            ->route('admin.patients.index')
            ->with('success', 'Data anak berhasil ditambahkan.');
    }

    // Menampilkan formulir edit
    public function edit(string $id)
    {
        $patient = Patient::findOrFail($id);

        $parents = User::where('role', 'parent')
            ->orderBy('name')
            ->get();

        return view('admin.patients.edit', compact('patient', 'parents'));
    }

    // Memperbarui data anak
    public function update(Request $request, string $id)
    {
        $patient = Patient::findOrFail($id);

        $validated = $request->validate([
            'patient_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('patients', 'patient_code')->ignore($patient->id),
            ],
            'pseudonym' => 'required|string|max:255',
            'age' => 'required|integer|min:1|max:18',
            'parent_id' => [
                'nullable',
                Rule::exists('users', 'id')->where('role', 'parent'),
            ],
        ]);

        $patient->update($validated);

        return redirect()
            ->route('admin.patients.index')
            ->with('success', 'Data anak berhasil diperbarui.');
    }

    // Menghapus data anak
    public function destroy(string $id)
    {
        $patient = Patient::findOrFail($id);
        $patient->delete();

        return redirect()
            ->route('admin.patients.index')
            ->with('success', 'Data anak berhasil dihapus.');
    }
}