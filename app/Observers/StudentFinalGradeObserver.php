<?php

namespace App\Observers;

use App\Models\StudentFinalGrade;
use Illuminate\Support\Facades\Cache;

class StudentFinalGradeObserver
{
    /**
     * Handle the StudentFinalGrade "created" event.
     *
     * @param  \App\Models\StudentFinalGrade  $grade
     * @return void
     */
    public function created(StudentFinalGrade $grade)
    {
        $this->updateCache($grade);
    }

    /**
     * Handle the StudentFinalGrade "updated" event.
     *
     * @param  \App\Models\StudentFinalGrade  $grade
     * @return void
     */
    public function updated(StudentFinalGrade $grade)
    {
        $this->updateCache($grade);
    }

    /**
     * Handle the StudentFinalGrade "deleted" event.
     *
     * @param  \App\Models\StudentFinalGrade  $grade
     * @return void
     */
    public function deleted(StudentFinalGrade $grade)
    {
        $this->updateCache($grade);
    }

    /**
     * Handle the StudentFinalGrade "restored" event.
     *
     * @param  \App\Models\StudentFinalGrade  $grade
     * @return void
     */
    public function restored(StudentFinalGrade $grade)
    {
        $this->updateCache($grade);
    }

    /**
     * Handle the StudentFinalGrade "force deleted" event.
     *
     * @param  \App\Models\StudentFinalGrade  $grade
     * @return void
     */
    public function forceDeleted(StudentFinalGrade $grade)
    {
        $this->updateCache($grade);
    }


    protected function updateCache(StudentFinalGrade $grade)
    {
        $student = $grade->student;
        
        Cache::forget('average_xyz' . $student->id);
        Cache::forget('ects_comp_xyz' . $student->id);

        $transcriptData = (new \App\Pipelines\DetailedTranscriptPipeline)->run($student);
        if ($transcriptData !== null) {
            // Fetch last semester and transfer semester
            $transferSemester = $transcriptData->get('transfers');
            $lastSemester = $transcriptData->last();

            // Use the AverageCalculator to compute the average
            $totals = \App\Services\Beder\AverageCalculator::getTotals($lastSemester, $transferSemester);
            $averageCGPAFormatted = number_format($totals['overall_overfour_average'] ?? 0, 2);
            $ectsCompleted = $totals['overall_ects_comp'] ?? 0;

            Cache::put('average_xyz' . $student->id, $averageCGPAFormatted);
            Cache::put('ects_comp_xyz' . $student->id, $ectsCompleted);
        } else {
            Cache::put('average_xyz' . $student->id, null);
            Cache::put('ects_comp_xyz' . $student->id, null);
        }
    }
}
