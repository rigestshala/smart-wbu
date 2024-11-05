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

        $transcript = (new \App\Services\Beder\TranscriptManager)->getTranscript($student, 'detailed');
        $transcriptTotals = $transcript->getTranscriptTotals();

        $cgpa = $transcriptTotals['overall_overfour_average'];
        $ectsCompleted = $transcriptTotals['overall_ects_comp'];

        Cache::put('average_xyz' . $student->id, $cgpa);
        Cache::put('ects_comp_xyz' . $student->id, $ectsCompleted);
        
    }
}
