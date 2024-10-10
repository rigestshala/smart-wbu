<?php

namespace App\Observers;

use App\Models\StudentTransferCourse;
use Illuminate\Support\Facades\Cache;

class StudentTransferCourseObserver
{
    /**
     * Handle the StudentTransferCourse "created" event.
     *
     * @param  \App\Models\StudentTransferCourse  $studentTransferCourse
     * @return void
     */
    public function created(StudentTransferCourse $studentTransferCourse)
    {
        $this->updateCache($studentTransferCourse);
    }

    /**
     * Handle the StudentTransferCourse "updated" event.
     *
     * @param  \App\Models\StudentTransferCourse  $studentTransferCourse
     * @return void
     */
    public function updated(StudentTransferCourse $studentTransferCourse)
    {
        $this->updateCache($studentTransferCourse);
    }

    /**
     * Handle the StudentTransferCourse "deleted" event.
     *
     * @param  \App\Models\StudentTransferCourse  $studentTransferCourse
     * @return void
     */
    public function deleted(StudentTransferCourse $studentTransferCourse)
    {
        $this->updateCache($studentTransferCourse);
    }

    /**
     * Handle the StudentTransferCourse "restored" event.
     *
     * @param  \App\Models\StudentTransferCourse  $studentTransferCourse
     * @return void
     */
    public function restored(StudentTransferCourse $studentTransferCourse)
    {
        $this->updateCache($studentTransferCourse);
    }

    /**
     * Handle the StudentTransferCourse "force deleted" event.
     *
     * @param  \App\Models\StudentTransferCourse  $studentTransferCourse
     * @return void
     */
    public function forceDeleted(StudentTransferCourse $studentTransferCourse)
    {
        $this->updateCache($studentTransferCourse);
    }

    /**
     * Update cache when StudentTransferCourse changes.
     *
     * @param  \App\Models\StudentTransferCourse  $studentTransferCourse
     * @return void
     */
    protected function updateCache(StudentTransferCourse $transferCourse)
    {
        $student = $transferCourse->student;

        // Remove the cached average for the student to ensure it's recalculated next time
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
