<?php

namespace App\Services\Beder;

use SimpleSoftwareIO\QrCode\Facades\QrCode;
use Illuminate\Support\HtmlString;
use \App\Services\Beder\Transcript\TranscriptPreReorganisation\Transcript as PreReorganisationTranscript;
use \App\Services\Beder\Transcript\TranscriptCurrent\Transcript as CurrentTranscript;


class TranscriptManager 
{

    public static function getTranscript($student) {
        try {
            ['type' => $transcriptType, 'data' => $transcriptData] = self::getTranscriptDataAndType($student);
        }
        catch (\Exception $e) {
            die($e->getMessage());
        }

        if($transcriptType === 'pre-reorganisation') {
            self::translateCourseName($transcriptData);
            $transcript = new PreReorganisationTranscript($student, $transcriptData);
            // dd($transcriptData);
            return $transcript;
        }

        if($transcriptType === 'current') {
            $transcript = new CurrentTranscript($student, $transcriptData);
            return $transcript;
        }
        
        throw new \Exception('transcript isn\'t pre-reorganisation nor current.');
        // TODO: implement for ongoing students
    }

    public static function getTranscriptPdf($student){
        return self::getTranscript($student)?->getPdf();   
    }

    public static function getTranscriptDataAndType($student) {
        if(in_array($student->status, ['graduated', 'terminated'])){
            $newBisStarted = '2024-06-24';
            $dateLeftBeder = $student->graduation?->graduation_date ?: $student->termination?->termination_date;
            
            $leftBederBeforeNewBis = $dateLeftBeder < $newBisStarted;
            if($leftBederBeforeNewBis) {
                $transcriptData = $student->transcripts()
                ->where('issue_date', '<', $newBisStarted)
                ->orderByDesc('issue_date')->first()?->data;
            }
            else {
                $transcriptData = $student->transcripts()->orderByDesc('issue_date')->first()?->data;
            }

            if($transcriptData === null) throw new \Exception('student never got a transcript');
            
            $transcriptType = self::getTranscriptTypeFromTranscriptData($transcriptData);
            return [
                'type' => $transcriptType, 
                'data' => self::parseArchivedTranscriptData($transcriptType, $transcriptData),
            ];
        }
        
        // $transcriptData = (new \App\Pipelines\FinalTranscriptPipeline)->run($student);
        // dd($transcriptData);
        $transcriptData = (new \App\Pipelines\FinalTranscriptPipeline)->run($student);

        // dd($transcriptData);
    
        return [
            'type' => 'current', 
            'data' => $transcriptData,
        ];
    }


    private static function getTranscriptTypeFromTranscriptData($transcriptData){
        if( strpos($transcriptData, 'a:') === 0) return 'pre-reorganisation';
        return 'current';
    }

    private static function parseArchivedTranscriptData($type, $data){
        if($type === 'pre-reorganisation') return unserialize($data);

        $data = json_decode(json_decode($data)->transcript ?? '', true);

        return collect($data)->mapWithKeys(function($semester, $name){
            $semester['grades'] = collect($semester['grades'])->map(function($courseData) {
                $courseId = $courseData['course']['course_id'] ?? $courseData['course']['id'];
                $courseData['course'] = \App\Models\Course::find($courseId);
                return (object) $courseData;
            });
            return [$name => $semester];
        });
    }

    public static function getTranscriptQr($transcriptKey)
    {
        try {
            // Generate a more beautiful and meaningful URI
            $url = route('transcript.verify', ['transcriptKey' => urlencode($transcriptKey)]);

            // Generate QR code SVG
            $qr = QrCode::format('svg')->size(90)->generate($url);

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

    private static function translateCourseName(&$transcriptData) {
        $courseIds = [];
        foreach($transcriptData['transcript']['semesters'] as $semName => $semester){
            foreach($semester['courses'] as $courseType => $courses){
                foreach($courses as $key => $course){
                    $courseIds[] = $course['course_id'];
                }
            }
        }

        $bisCourses = \App\Models\Course::find($courseIds);

        foreach($transcriptData['transcript']['semesters'] as $semName => $semester){
            foreach($semester['courses'] as $courseType => $courses){
                foreach($courses as $key => $course){
                    $course['name'] = $bisCourses->firstWhere('id', $course['course_id'])->translatedName;
                    $transcriptData['transcript']['semesters'][$semName]['courses'][$courseType][$key] = $course;
                }
            }
        }
    }
}