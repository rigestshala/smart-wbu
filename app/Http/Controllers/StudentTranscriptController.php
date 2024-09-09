<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentTranscript;
use App\Services\Beder\TranscriptManager;
use Illuminate\Http\Request;


class StudentTranscriptController extends Controller
{

    public function index(Student $student, $lang){
        app()->setLocale($lang);
        return TranscriptManager::getTranscriptPdf($student);
    }

    public function verifyTranscript($transcriptKey)
    {
        // Here you can perform validation and look up the transcript using the transcriptKey
        $transcript = StudentTranscript::where('transcript_key', $transcriptKey)->first();

        if ($transcript) {
            return view('transcripts.verify', ['transcript' => $transcript]);
        } else {
            echo 'Invalid transcript key. Please check the key and try again.';
            return;
        }
    }

    public function unofficial(Student $student, $lang)
    {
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
