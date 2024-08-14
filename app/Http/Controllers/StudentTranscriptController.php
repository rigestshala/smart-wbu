<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Services\Beder\TranscriptManager;

class StudentTranscriptController extends Controller
{

    public function index(Student $student, $lang){
        app()->setLocale($lang);
        return TranscriptManager::getTranscriptPdf($student);
    }
}
