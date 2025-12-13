<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ResumeController extends Controller
{
    public function download()
{
    $filePath = storage_path('resume.pdf');

    if (!file_exists($filePath)) {
        abort(404, 'File not found');
    }

    return response()->download($filePath, 'My_Resume.pdf');
}
}
