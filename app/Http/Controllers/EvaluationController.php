<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use App\Http\Requests\CourseEvaluationPostRequest;

class EvaluationController extends Controller
{
    protected $currentSemester;

    public function __construct()
    {
        $this->currentSemester = app('latestSemester');
    }

    public function index()
    {

        $courses = Course::where('department_id', 7)->orderBy('id', 'DESC')->paginate(20);

        return view('courses.evaluation.index', compact('courses'));
    }

    public function show(Course $course)
    {
        $this->authorize('ownsCourse', $course);
        
        return view('courses.evaluation.show', compact('course'));
    }

    public function update(CourseEvaluationPostRequest $request, Course $course)
    {
        $sum = 0;
        if ( !$course->version->is_thesis ) {
            $sum = $request->get('midterm_count') * $request->get('midterm_percent') +
                $request->get('quiz_count') * $request->get('quiz_percent') +
                $request->get('project_count') * $request->get('project_percent') +
                $request->get('term_project_count') * $request->get('term_project_percent') +
                $request->get('lab_count') * $request->get('lab_percent') +
                $request->get('attendance_count') * $request->get('attendance_percent');
        }

        if ($sum > 100) throw new \Exception('Total Evaluation Percent cannot be higher or equal to 100%!');

        $assignment_count = $request->get('project_count') + $request->get('term_project_count');

        $total = 16 * $course->duration_hours +
            14 * $request->get('off_classroom_study_hour') +
            $assignment_count * $request->get('assignment_hour') +
            $request->get('midterm_count') * $request->get('midterm_hour') +
            $request->get('final_hour') +
            $request->get('other_count') * $request->get('other_hour');

        $finalExamPercent = 100 - $sum;

        $totalWorkloadOverHours = intval(round($total / 25));

        if (!($totalWorkloadOverHours == $course->ects)) abort(403);


        $data = $request->input();
        $course->update($data);
        $course->final_percent = $finalExamPercent;
        $course->off_classroom_study_count = 14;
        $course->assignment_count = $assignment_count;
        $course->save();
        return redirect()->route('course.evaluation.show', $course->id)
            ->with('status', ['type' => 'success', 'title' => 'successfull action!']);
    }

    public function finalize(CourseEvaluationPostRequest $request, Course $course)
    {

        $this->update($request, $course);
        // lock evaluation
        $course->is_locked = true;
        $course->save();

        $course->exams()->delete();

        $examTypes = [
            'midterm' => 'midterm_count', 
            'quiz' => 'quiz_count', 
            'project' => 'project_count', 
            'term_project' => 'term_project_count',
            'lab' => 'lab_count',
            'attendance' => 'attendance_count',
            'final' => 'is_always_one',
        ];

        $exams = [];

        foreach ($examTypes as $examName => $examCount) {
            if($course->{$examCount} > 0){
                for ($i = 0; $i < $course->{$examCount}; $i++) {
                    $exams[] = [
                        'course_id' => $course->id,
                        'semester_id' => $this->currentSemester->id,
                        'type' => $examName,
                        'order' => $i+1,
                        'percent' => $course->{$examName . '_percent'},
                    ];
                }
            }
            if($examName === 'final'){
                $exams[] = [
                    'course_id' => $course->id,
                    'semester_id' => $this->currentSemester->id,
                    'type' => $examName,
                    'order' => 1,
                    'percent' => $course->final_percent,
                ];
            }
        }

        $course->exams()->createMany($exams);


        return redirect()->route('course.evaluation.show', $course->id)
            ->with('status', ['type' => 'success', 'title' => 'finalized successfully!']);
    }
}
