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
        
        Cache::forget('average_xzy' . $student->id);
        Cache::forget('ects_comp_xyz' . $student->id);

        $transcript = (new \App\Services\Beder\TranscriptManager)->getTranscript($student, 'detailed');
        $transcriptTotals = $transcript->getTranscriptTotals();

        $cgpa = $transcriptTotals['overall_overfour_average'];
        $ectsCompleted = $transcriptTotals['overall_ects_comp'];

        Cache::put('average_xzy' . $student->id, $cgpa);
        Cache::put('ects_comp_xyz' . $student->id, $ectsCompleted);
       
    }
}
