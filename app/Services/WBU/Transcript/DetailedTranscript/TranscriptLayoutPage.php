<?php

namespace App\Services\WBU\Transcript\DetailedTranscript;

class TranscriptLayoutPage
{
    private $maximumPageHeight;
    private $headerHeight;

    private $pageHeight = 0;
    private $firstPage;
    private $lastPage;

    public $semesters = [];

    public function __construct($firstPage)
    {
        $this->maximumPageHeight = config('transcript.maximum_page_height');
        $this->headerHeight = config('transcript.header_height');

        $this->firstPage = $firstPage;
        $this->lastPage = false;

        $this->addPageHeader($firstPage);
        $this->addPageFooter();
       
    }

    public function addSemester($semester, $isLast = false)
    {
        if($isLast) {
            $this->lastPage = true;
            $this->pageHeight += config('transcript.transcript_totals_height');
            $this->pageHeight += config('transcript.signature_height');
        }

        $semesterHeight = $semester['height'];
        // ['height' => $semesterHeight] = $semester;

        $newPageHeight = $this->pageHeight + $semesterHeight;

        if ($newPageHeight < $this->maximumPageHeight) {
            $this->pageHeight = $newPageHeight;
            $semesterId = $semester['semesterId'];
            $this->semesters[$semesterId] = $semester;

            return true;
        }
        return false;
    }

    public function getSemesters()
    {
        return collect($this->semesters);
    }

    private function addPageHeader($firstPage)
    {
        $this->pageHeight += $this->headerHeight;

        if($firstPage) {
            $this->pageHeight += config('transcript.student_data_height');
        }
    }

    private function addPageFooter()
    {
        $this->pageHeight += config('transcript.footer_height');
    }


}
