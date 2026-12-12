<?php

namespace App\Http\Controllers\Parent;

use App\Http\Controllers\Controller;
use App\Models\EducationContent;
use Illuminate\Support\Facades\Storage;

class EducationController extends Controller
{
    public function index()
    {
        $contents = EducationContent::where('is_published', true)
            ->whereIn('target_audience', ['parent', 'all'])
            ->latest()
            ->get();

        return view('parent.education.index', compact('contents'));
    }

    public function download(EducationContent $educationContent)
    {
        abort_unless(
            $educationContent->is_published &&
            in_array($educationContent->target_audience, ['parent', 'all']),
            404
        );

        abort_unless($educationContent->file_path, 404);

        abort_unless(
            Storage::disk('local')->exists($educationContent->file_path),
            404
        );

        return Storage::disk('local')->download(
            $educationContent->file_path,
            $educationContent->file_name
        );
    }
}