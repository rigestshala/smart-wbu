<?php

namespace App\Console\Commands;

use App\Models\Course;
use App\Models\Semester;
use App\Models\CourseSurveyStatistics;
use App\Models\SurveyQuestion;
use App\Services\SurveyService;
use Illuminate\Console\Command;

class CalculateSurveyStatistics extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'survey:calculate-statistics {semesterId}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate and store the survey statistics (mean and percentage) for all courses in a given semester.';

    protected $surveyService;

    public function __construct(SurveyService $surveyService)
    {
        parent::__construct();
        $this->surveyService = $surveyService;
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $semesterId = $this->argument('semesterId');
        
        // Find the semester
        $semester = Semester::find($semesterId);

        if (!$semester) {
            $this->error("Semester with ID $semesterId not found.");
            return;
        }

        $courses = Course::where('semester_id', $semesterId)->get();

        $questions = SurveyQuestion::where('semester_id', $semester->id)
        ->where('lang_id', 1)
        ->orderBy('order')
        ->get();


        foreach ($courses as $course) {
            $this->info("Processing course: {$course->code}");

            $mean = 0.00;
            $percentage = 0.00;

            foreach($course->surveyPersonnel as $personnel)
            {
                foreach ($questions as $question) {
                    $stats = $this->surveyService->getSurveyAnswerStats($course, $personnel, $semester, $question);
                    $questionStats[$question->id] = $stats;
                
                    $percentage += $stats['percentage'];
                    $mean += $stats['mean'];
                }
                
                if (count($questions) > 0) {
                    $percentage = number_format(($percentage / count($questions)), 2);
                    $mean = number_format(($mean / count($questions)), 2);
                }

                $count = 0;
                foreach ($course->students as $student) {
                    if ($student->hasCompletedSurvey($course->id, $course->semester_id)) {
                        $count++;
                    }
                }

                // Check if the statistics already exist
                $existingStats = CourseSurveyStatistics::where('course_id', $course->id)->first();

                if ($existingStats) {
                    // Update the existing record
                    $existingStats->update([
                        'mean' => $mean,
                        'percentage' => $percentage,
                        'completed_count' => $count,
                        'personnel_id' => $personnel->id,
                    ]);
                    $this->info("Updated statistics for course: {$course->code}");
                } else {
                    // Create a new record
                    CourseSurveyStatistics::create([
                        'course_id' => $course->id,
                        'mean' => $mean,
                        'percentage' => $percentage,
                        'completed_count' => $count,
                        'personnel_id' => $personnel->id,
                    ]);
                    $this->info("Created statistics for course: {$course->code}");
                }
            }
        }

        $this->info('Survey statistics calculation completed.');
    }
}
