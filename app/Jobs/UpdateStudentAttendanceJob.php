<?php

namespace App\Jobs;

use App\Models\Student;
use App\Models\StudentCourse;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UpdateStudentAttendanceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $studentIds;
    protected $courseId;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct(array $studentIds, $courseId)
    {
        $this->studentIds = $studentIds;
        $this->courseId = $courseId;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        foreach ($this->studentIds as $studentId) {
            // Logic to update student attendance and percentages
            $student = Student::findOrFail($studentId);
            $studentCourse = StudentCourse::query()
                ->where('student_id', $studentId)
                ->where('semester_id', app('currentSemester')->id)
                ->where('course_id', $this->courseId)
                ->first();

            $studentCourseAttendance = $student->generateAttendancePercent($course);
            $studentCourse->update(['attendance_percent' => $studentCourseAttendance]);
        }
    }
}
