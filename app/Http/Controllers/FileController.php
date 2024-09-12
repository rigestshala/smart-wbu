<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Response;

class FileController extends Controller
{
    public function index()
    {
        if (Gate::denies('student_affairs')) {
            abort(403);
        }

        $files = Storage::disk('student_affairs')->files();

        return view('exports.student_affairs.files.index', compact('files'));
    }

    public function download($filename)
    {
        if (Gate::denies('student_affairs')) {
            abort(403);
        }

        $filePath = storage_path('app/student_affairs/' . $filename);

        if (file_exists($filePath)) {
            // Clear any previous output buffer
            ob_end_clean();
    
            // Create the response and download the file
            return Response::download($filePath, $filename);
        }

        abort(404, 'File not found.');
    }

    public function delete($filename)
    {
        if (Gate::denies('student_affairs')) {
            abort(403);
        }

        if (Storage::disk('student_affairs')->exists($filename)) {
            Storage::disk('student_affairs')->delete($filename);
            return redirect()->back()->with('status', ['type' => 'success', 'title' => 'Deleted!']);
        }

        return redirect()->back()->with('status', ['type' => 'error', 'title' => 'File not found!']);
    }
}
