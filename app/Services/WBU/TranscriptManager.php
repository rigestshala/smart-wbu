<?php

namespace App\Services\WBU;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\HtmlString;
use \App\Services\WBU\Transcript\DetailedTranscript\Transcript as DetailedTranscript;
use \App\Services\WBU\Transcript\FinalTranscript\Transcript as FinalTranscript;


class TranscriptManager 
{

    public static function getTranscript($student, $forceType = null) {
        // $transcriptFormat = 'final';
        $transcriptFormat = 'detailed';
        $calculationMatrix = ['overfour' => 'ects', 'overten' => 'ects'];
        // $forceType = ['overfour' => 'credit', 'overten' => 'credit'];

        // TODO: When did the average calcuation weight change for newly registered students?

        // BACKPAGES
        // superold
        //     ->bachelor (D-)
        //     ->master (C-)
        // old
        //     ->bachelor (D-)
        //     ->master (C-)


        // eng pro ->backpage tjeter, supozohet me ECTS, duhet kuptuar, ngel me C-
        // new ->backpage plot, ngelin te gjithe me D-
    
        // if($student->reg_date < '2020-12-31'){
        //     $calculationMatrix = ['overfour' => 'credit', 'overten' => 'credit'];
        // }
        // else if($student->reg_date < '2024-09-20'){
        //     $calculationMatrix = ['overfour' => 'ects', 'overten' => 'ects'];
        // }
        
        // Check if the student ID is 4387 (Ornela Klosi)
        // if($student->id == 4387) {
        //     $calculationMatrix = ['overfour' => 'ects', 'overten' => 'ects'];
        // }
        // if($student->id == 3201) {
        //     $calculationMatrix = ['overfour' => 'ects', 'overten' => 'ects'];
        //     $transcriptFormat = 'detailed';
        //     // dd('here');
        // }
    
        // BASED ON GRADUATIONS
        // if($student->status === 'graduated' && $student->graduation?->graduation_date < '2020-12-31'){
        //     $calculationMatrix = ['overfour' => 'credit', 'overten' => 'credit'];
        //     $transcriptFormat = 'detailed';
        //     // dd('here');
        // }
        // elseif($student->status === 'graduated' && $student->graduation?->graduation_date < '2024-08-15')
        // {
        //     $calculationMatrix = ['overfour' => 'ects', 'overten' => 'ects'];
        //     // dd('here');
        // }

        // BASED ON TERMINATIONS
        // if($student->status === 'terminated' && $student->termination?->date < '2022-12-31'){
        //     $calculationMatrix = ['overfour' => 'credit', 'overten' => 'credit'];
        //     $transcriptFormat = 'detailed';
        // }


        if($forceType) $transcriptFormat = $forceType;

        // $calculationMatrix = ['overfour' => 'ects', 'overten' => 'ects'];

        if($transcriptFormat === 'detailed') {
            $transcriptData = (new \App\Pipelines\DetailedTranscriptPipeline)
                ->setCalculationMatrix($calculationMatrix)
                ->run($student);
            // dd($transcriptData);
            $transferSemester = $transcriptData->get('transfers');
            // $lastSemester = $transcriptData->last();
            if ($transcriptData->count() === 1 && isset($transferSemester)) {
                $lastSemester = null; 
            } else {
                $lastSemester = $transcriptData->last();
            }
            $transcriptTotals = \App\Services\WBU\AverageCalculator::getTotals($lastSemester, $transferSemester, $calculationMatrix);
                
            // dd($transcriptData);
            $transcript = new DetailedTranscript($student, $transcriptData, $transcriptTotals);
            return $transcript;
        }

        if($transcriptFormat === 'final') {
            $transcriptData = (new \App\Pipelines\FinalTranscriptPipeline)
                ->setCalculationMatrix($calculationMatrix)
                ->run($student);
            
            $transferSemester = $transcriptData->get('transfers');
            $lastSemester = $transcriptData->last();
            $transcriptTotals = \App\Services\WBU\AverageCalculator::getTotals($lastSemester, $transferSemester, $calculationMatrix);

            $transcript = new FinalTranscript($student, $transcriptData, $transcriptTotals);
            return $transcript;
        }
        
        throw new \Exception('transcript isn\'t pre-reorganisation nor current.');
    }

    public static function getTranscriptPdf($student){
        return self::getTranscript($student)?->getPdf();   
    }

    public static function getTranscriptQr($transcriptKey)
    {
        try {
            // Generate a more beautiful and meaningful URI
            $url = route('transcript.verify', ['transcriptKey' => urlencode($transcriptKey)]);

            // Generate QR code SVG
            $qr = QrCode::format('svg')->size(60)->generate($url);

            // Remove XML declaration
            $qr = \Str::after($qr, "\n");

            // Wrap SVG in HtmlString
            $qr = new HtmlString($qr);
            
            return $qr;
        } catch (\Exception $e) {
            // Log or handle the error appropriately
            \Log::error('QR code generation failed: ' . $e->getMessage());
            return null;
        }
    }
}