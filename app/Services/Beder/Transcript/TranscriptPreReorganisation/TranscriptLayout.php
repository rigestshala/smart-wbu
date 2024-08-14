<?php

namespace App\Services\Beder\Transcript\TranscriptPreReorganisation;

class TranscriptLayout
{
    private $pages;
    // private $transcriptTotalsHeight;
    private $semesterHeightMap;

    public function __construct($semesters)
    {
        $this->pages = collect();

        // $this->transcriptTotalsHeight = config('transcript.transcript_totals_height');

        $this->semesterHeightMap = TranscriptLayoutPageSemester::getSemesterHeightMap($semesters);
        // $this->paginateSemesters();
    }

    public function getPages(){
        return $this->pages;
    }

    public function paginateSemesters()
    {
        $currentPage = $this->addNewPage();

        $semesterIds = $this->semesterHeightMap->keys();

        $currentSemesterIdIndex = 0;

        while ($currentSemesterIdIndex < $semesterIds->count()) {
            $semesterId = $semesterIds->get($currentSemesterIdIndex);
            $semester = $this->semesterHeightMap->get($semesterId);
            $semester['semesterId'] = $semesterId;

            $canAddToPage = $currentPage->addSemester($semester);

            if ($canAddToPage) {
                $currentSemesterIdIndex++;
            } else {
                $this->pages->push($currentPage);
                $currentPage = $this->addNewPage();
            }
        }
        $this->pages->push($currentPage);
        return $this->pages;
    }

    private function addNewPage()
    {
        return new TranscriptLayoutPage();
    }
}
