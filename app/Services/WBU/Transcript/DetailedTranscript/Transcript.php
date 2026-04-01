<?php

namespace App\Services\WBU\Transcript\DetailedTranscript;

// use Str;
use Ramsey\Uuid\Uuid;
use PDF;
use App\Models\ArchivedTranscript;
use App\Models\StudentTranscript;
use App\Services\WBU\TranscriptManager;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

// TODO: Remove after update
use SimpleSoftwareIO\QrCode\BaconQrCodeGenerator as Generator;

class Transcript
{  
  private $key;
  private $student;
  private $transcriptData;
  private $transcriptTotals;


  public function __construct($student, $transcriptData, $transcriptTotals)
  {
    $this->key = app('oldBisHelper')->get_random_letters();

    $this->transcriptData = $transcriptData;
    $this->transcriptTotals = $transcriptTotals;
    $this->student = $student;
  }

  public function getTranscriptData() {
    return $this->transcriptData;
  }
  
  public function getTranscriptTotals() {
    return $this->transcriptTotals;
  }

  public function getPdf()
  {
    $student = $this->student;

    $config = $this->getTranscriptConfiguration();
    $pageLayout = $this->calculateTranscriptLayout();

    $backpage = $this->getBackpage();

    if($backpage === null) {
      echo 'Issue with backpage - contact IT Office';
    }

    $backpage = resource_path("views/print/transcripts/backpages/templates/$backpage.pdf");
    
    ['text' => $controlNumber, 'order' => $controlOrder] = $this->getTranscriptControlNumber();

    if (\Route::currentRouteName() === 'print.transcript.unofficial') {
      $controlNumber = 'unofficial';
    }

    $transcriptData = [
      'key'     => $this->key,
      'qr'      => TranscriptManager::getTranscriptQr($controlNumber),
      'data'    => $this->transcriptData,
      'pages'   => $pageLayout,
      'student' => $student,
      'control_number' => $controlNumber,
      'date_issued' => \Carbon\Carbon::parse('2025-11-26'), //\Carbon\Carbon::now(),
      'has_overten' => true,
      'backpage' => $backpage,
      'transcriptTotals' => $this->getTranscriptTotals(),
    ];

    try{
    $pdf = PDF::loadView('print.transcripts.detailed.main', $transcriptData, [], $config);
      
      if (\Route::currentRouteName() !== 'print.transcript.unofficial') {
        \DB::statement('SET search_path TO grade_history');
        \DB::table('student_transcripts')
          ->insert([
            'transcript_key' => $transcriptData['key'],
            'control_number' => $transcriptData['control_number'],
            'student_id' => $student->id,
            'issue_date' => $transcriptData['date_issued'],
            'data' => collect([
              'student' => $student->toJson(),
              'transcript' => collect($this->transcriptData)->toJson(),
              'has_overten' => true,
              'backpage' => $backpage,          
            ])->toJson(),
            'control_no_order' => $controlOrder,
            'language' => app()->getLocale(),
        ]);
      }
    }
    catch(\Exception $e){
      die($e->getMessage() . ' ' . '- Contact IT Office');
    }

    return $pdf->stream();
    return $pdf->download("Transcript_" . $this->key .".pdf");
  }


  private function getBackpage() {
    $student = $this->student;
    $locale = app()->getLocale();

    if($student->studyProgram->id === 8) return "master_eng_pro_$locale";

    if($student->studyProgram->type === 'bachelor') return "bachelor_$locale";

    if($student->studyProgram->type === 'master'){
        if($student->studyProgram->master_type === 'science'){
            return "master_sci_$locale";
        }
        else{
            return "master_pro_$locale";
        }
    }
    return null;
  }

  private function getTranscriptControlNumber()
  {

    // $controlNumber = random_int(100, 999) . \Carbon\Carbon::now()->format('ymd') . random_int(100, 999);
    $controlNumber =  substr(str_shuffle('0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ'), 0, 8);

    // make sure it doesn't exist
    $exists = StudentTranscript::where('control_number', $controlNumber)->exists();
    if($exists) {
      $controlNumber = $this->getTranscriptControlNumber();
    } 

    // $transcriptSequenceStart = config('transcript.student_transcript_control_no_begin');
    // $lastTranscript = StudentTranscript::orderByDesc('id')->limit(1)->first();
    // $continueOldSequence = \Str::startsWith($lastTranscript?->control_number, $transcriptSequenceStart);

    // $controlNumber = config('transcript.student_transcript_control_no_begin');

    // if($continueOldSequence) $order = $lastTranscript->control_no_order + 1;
    // else $order = 1;
    $order = 0;
    
    return ['order' => $order, 'text' => $controlNumber . $order];
  }


  private function getTranscriptConfiguration()
  {
      return [
        'margin_top' => 0,
        'margin_bottom' => 0,
        'margin_left' => 0,
        'margin_right' => 0,
        'mode' => 'utf-8',
        'format' => [210, 297],
        'orientation' => 'P',
      ];
  }

  private function calculateTranscriptLayout()
  {
      $semesters = $this->transcriptData; //['transcript']['semesters'];
      $transcriptLayout = new TranscriptLayout($semesters);
      $pages = $transcriptLayout->paginateSemesters();
      // dd($pages);
      return $pages;
  }
}
?>
