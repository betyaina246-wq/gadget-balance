<?php

namespace App\Http\Controllers\Pharmacy;

use App\Http\Controllers\Controller;
use App\Models\EducationContent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EducationController extends Controller
{
    public function index()
    {
        $educationContents = EducationContent::with('author')
            ->latest()
            ->get();

        return view('pharmacy.education.index', compact('educationContents'));
    }

    public function create()
    {
        return view('pharmacy.education.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'content' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png|max:20480',
            'target_audience' => 'required|in:parent,all',
        ]);

        if (!$request->filled('content') && !$request->hasFile('file')) {
            return back()
                ->withErrors(['content' => 'Isi materi atau unggah file harus diisi.'])
                ->withInput();
        }

        $data = [
            'author_id' => auth()->id(),
            'title' => $validated['title'],
            'category' => $validated['category'],
            'content' => $validated['content'] ?? null,
            'target_audience' => $validated['target_audience'],
            'is_published' => $request->boolean('is_published'),
        ];

        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');

            $data['file_path'] = $uploadedFile->store('education', 'local');
            $data['file_name'] = $uploadedFile->getClientOriginalName();
            $data['file_mime'] = $uploadedFile->getMimeType();
        }

        EducationContent::create($data);

        return redirect()
            ->route('pharmacy.education.index')
            ->with('success', 'Materi berhasil ditambahkan.');
    }

    public function edit(EducationContent $educationContent)
    {
        return view('pharmacy.education.edit', compact('educationContent'));
    }

    public function update(Request $request, EducationContent $educationContent)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'content' => 'nullable|string',
            'file' => 'nullable|file|mimes:pdf,doc,docx,ppt,pptx,jpg,jpeg,png|max:20480',
            'target_audience' => 'required|in:parent,all',
        ]);

        if (
            !$request->filled('content') &&
            !$request->hasFile('file') &&
            !$educationContent->file_path
        ) {
            return back()
                ->withErrors(['content' => 'Materi harus berisi tulisan atau file.'])
                ->withInput();
        }

        $data = [
            'title' => $validated['title'],
            'category' => $validated['category'],
            'content' => $validated['content'] ?? null,
            'target_audience' => $validated['target_audience'],
            'is_published' => $request->boolean('is_published'),
        ];

        if ($request->hasFile('file')) {
            $uploadedFile = $request->file('file');

            $newPath = $uploadedFile->store('education', 'local');

            if ($educationContent->file_path) {
                Storage::disk('local')->delete($educationContent->file_path);
            }

            $data['file_path'] = $newPath;
            $data['file_name'] = $uploadedFile->getClientOriginalName();
            $data['file_mime'] = $uploadedFile->getMimeType();
        }

        $educationContent->update($data);

        return redirect()
            ->route('pharmacy.education.index')
            ->with('success', 'Materi berhasil diperbarui.');
    }

    public function destroy(EducationContent $educationContent)
    {
        if ($educationContent->file_path) {
            Storage::disk('local')->delete($educationContent->file_path);
        }

        $educationContent->delete();

        return redirect()
            ->route('pharmacy.education.index')
            ->with('success', 'Materi berhasil dihapus.');
    }

    public function download(EducationContent $educationContent)
    {
        if (
            !$educationContent->file_path ||
            !Storage::disk('local')->exists($educationContent->file_path)
        ) {
            abort(404, 'File materi tidak ditemukan.');
        }

        return Storage::disk('local')->download(
            $educationContent->file_path,
            $educationContent->file_name
        );
    }
}
