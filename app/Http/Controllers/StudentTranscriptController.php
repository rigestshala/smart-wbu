<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentTranscript;
use App\Services\WBU\TranscriptManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;


class StudentTranscriptController extends Controller
{

    public function index(Student $student, $lang){
        if (Gate::denies('student_affairs')) {
            abort(403);
        }
        app()->setLocale($lang);
        return TranscriptManager::getTranscriptPdf($student);
    }

    public function indexSpecial(Student $student, $lang){
        if (Gate::denies('student_affairs')) {
            abort(403);
        }
        \DB::statement('SET search_path TO grade_history');
        app()->setLocale($lang);
        return TranscriptManager::getTranscriptPdf($student);
    }

    public function verifyTranscript($transcriptKey)
    {

        \DB::statement('SET search_path TO grade_history');
        // Here you can perform validation and look up the transcript using the transcriptKey
        $transcript = StudentTranscript::where('control_number', $transcriptKey)->first();

        \DB::statement('SET search_path TO public');
        $student = Student::find($transcript->student_id);

        \DB::statement('SET search_path TO grade_history');

        if ($transcript) {
             $transcriptObj = TranscriptManager::getTranscript($student, 'detailed');
             $transcriptTotals = $transcriptObj->getTranscriptTotals();
 
             return view('transcripts.verify', compact('transcript', 'transcriptTotals'));
            // return view('transcripts.verify', ['transcript' => $transcript]);
        } else {
            echo 'Invalid transcript key. Please check the key and try again.';
            return;
        }
    }

    public function unofficial(Student $student, $lang)
    {
        if (Gate::denies('student_affairs') && Gate::denies('student')) {
            abort(403);
        }
        app()->setLocale($lang);
        return TranscriptManager::getTranscriptPdf($student);
    }

    public function redirectOldTranscript(Request $request)
    {
        // Retrieve the old transcriptKey from the query string
        $transcriptKey = $request->query('i');

        if ($transcriptKey) {
            return redirect()->route('transcript.verify', ['transcriptKey' => urlencode($transcriptKey)]);
        }

        echo 'Transcript key is missing. Please provide a valid key.';
        return;
    }
}
