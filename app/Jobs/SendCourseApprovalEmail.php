<?php

namespace App\Jobs;

use App\Mail\CourseRegistrationApproved;
use App\Models\Student;
use Illuminate\Bus\Queueable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class SendCourseApprovalEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $studentId;
    protected $advisorEmail;

    /**
     * Create a new job instance.
     */
    public function __construct($studentId, $advisorEmail)
    {
        $this->studentId = $studentId;
        $this->advisorEmail = $advisorEmail;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $student = Student::with(['studyProgram.department.faculty', 'courses'])
            ->findOrFail($this->studentId);

        $studentEmail = $student->email;
        $advisorEmail = $this->advisorEmail;
        
        Mail::to($studentEmail)
            ->cc($advisorEmail)
            ->send(new CourseRegistrationApproved($student));
    }
}
