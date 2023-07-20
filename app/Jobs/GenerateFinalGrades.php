<?php

namespace App\Jobs;

use App\Models\Course;
use App\Models\FinalGradeData;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class GenerateFinalGrades implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $course;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(Course $course)
    {
        $this->course = $course;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $course = $this->course;
        $gradeCalculator = app('gradeCalculator');
        $allData = $gradeCalculator->calculateOverallGrades($course->id);

        //$finalGradeData = $course->finalGradeData;
       
        // if ($finalGradeData) {
        //     $course->finalGradeData()->update([
        //         'course_id' => $course->id,
        //         'data' => json_encode($allData)
        //     ]);
        // }else{
            $course->finalGradeData()->create([
                'course_id' => $course->id,
                'data' => json_encode($allData)
            ]);
        // }
    }
}
