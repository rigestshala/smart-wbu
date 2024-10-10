<?php

namespace App\Pipelines;

use App\Facades\EvaluationSystem;
use App\Services\Beder\AverageCalculator;

use App\Models\Student;
use App\Models\Semester;
use App\Models\StudentTransferCourse;
use App\Models\StudentTransferGrade;

class FinalTranscriptPipeline extends Pipeline
{

    public $steps = [
        'Select evaluation system',
        'Get final grades',
        'Resolve evaluation',
        'Handle code changes',
        'Get only last repeats',
        'Order course by code',
        'Separate Transfer Courses',
        'Separate Conditional Courses',
        'Add averages',
        'Add semester info',
    ];

    private $student;
    private $evaluationSystem;
    private $calculationMatrix = ['overfour' => 'credit', 'overten' => 'ects'];

    public function selectEvaluationSystem(Student $student)
    {
        $this->student = $student;
        $this->evaluationSystem = EvaluationSystem::student($student);
        return $student;
    }

    public function setCalculationMatrix($cm)
    {
        $this->calculationMatrix = $cm;
        return $this;
    }

    public function getFinalGrades(Student $student)
    {
        $this->student = $student;
//    dd($student->finalGrades);
        return $student->finalGrades;//->load('course.definitionVersion');
    }

    public function resolveEvaluation($finalGrades)
    {

        return $finalGrades->map(function ($grade) {
            return $this->evaluationSystem->grade($grade);
        });
    }

    /**
     * Resolve course code changes through a simple mechanism
     * of concatenating the old and the new code separated
     * by a _. For ex. ABC_DEF
     *
     * @return string
     */
    public function handleCodeChanges($grades)
    {
        $codeChanges = collect(config('courses.code_changes'));

        return $grades->map(function ($grade) use ($codeChanges, $grades) {
            $code = $grade->course->code;

            if ($codeChanges->has($code)) {
                $code = $code . '_' . $codeChanges->get($code);
            } else if ($codeChanges->contains($code)) {
                $code = $codeChanges->flip()->get($code) . '_' . $code;
            }

            $grade->setAttribute('courseCode', $code);

            return $grade;
        });
    }

    public function getOnlyLastRepeats($grades)
    {
        $groupedByCourseCode = $grades->groupBy('courseCode');

        $groupedByCourseCode = $groupedByCourseCode->map( function($grades) {
             return $grades->sort(function ($first, $second) {
                 // Transfer grades come first (should be discarded if repeated)
                 if (get_class($first) == StudentTransferCourse::class) return -1;
                 else if (get_class($second) == StudentTransferCourse::class) return 1;
                 // Otherwise order by id
                 return $first->final_grade_id - $second->final_grade_id;
             });
         });
//        dd($groupedByCourseCode);

        $groupedByCourseCode->transform(function ($grades) {
            return [$grades->last()];
            foreach ($grades as $index => $grade) {
                if ($index == 0) $repeat = false;
                else $repeat = true;

                $grade->setAttribute('repeat', $repeat);
            }
            return $grades;
        });

        return $groupedByCourseCode->flatten();
    }

    public function orderCourseByCode($grades)
    {
        // if(isset($_COOKIE['rigest'])){
        //     dd($grades);
        // }
        return $grades->sortBy('courseCode');
        
    }

    public function separateTransferCourses($grades)
    {
        $separatedGrades = $grades->partition(function ($grade) {
            // NOTE: student 182040030 had a transfer course that was 'repeated'
            return get_class($grade) == StudentTransferCourse::class;
        });

        return collect([
            'transfers' => $separatedGrades->get(0),
            'normal' => $separatedGrades->get(1),
        ]);
    }

    public function separateConditionalCourses($grades)
    {


        // TODO: use when curricula is consolidated
        /*
        $normalCourseDefinitionIds = $this->student->curriculum->courses->pluck('id');
        $electiveCourseDefinitionIds = $this->student->curriculum->electives->pluck('id');

        $curriculumCourseDefinitionIds = $normalCourseDefinitionIds->merge($electiveCourseDefinitionIds);

        $separatedGrades = $grades['normal']->partition(function ($grade) use ($curriculumCourseDefinitionIds) {
            return !$curriculumCourseDefinitionIds->contains($grade->course->definitionVersion->id);
        });
        */

        $separatedGrades = $grades['normal']->partition(function ($grade) {
            if ($grade->student->studyProgram->type === 'bachelor') return false;

            return intval( $grade->course->code[4] ) < 4;
        });

        // dd([$curriculumCourseDefinitionIds, $separatedGrades]);

        $conditionalGrades = $separatedGrades->get(0);
        $normalGrades = $separatedGrades->get(1);
        // dd($conditionalCourses);
        $conditionalGrades = $conditionalGrades->map(function ($grade) {
            $evaluation = $grade->evaluation;
            $evaluation['letter'] = 'S';
            $evaluation['overten'] = '-';
            $evaluation['countCredit'] = false;
            $evaluation['countPoint'] = false;
            $evaluation['countEcts'] = false;

            $grade->setAttribute('evaluation', $evaluation);
            return $grade;
        });

        return collect([
            'transfers' =>  $grades['transfers'],
            'conditional' => $conditionalGrades,
            'normal' => $normalGrades,
        ]);
    }

    public function addAverages($grades)
    {
        // dd(AverageCalculator::getGradeAverages($grades, 'ects', ['overfour', 'overten']));

        // dd($this->setCalculationMatrix);
        $allSemesters = AverageCalculator::getGradeAverages( $grades->except(['transfers', 'conditional']) , $this->calculationMatrix);
        $conditionalSemester = AverageCalculator::getGradeAverages( $grades->only('conditional') , $this->calculationMatrix);

        $transferSemester = AverageCalculator::getGradeAverages( $grades->only('transfers') , $this->calculationMatrix);
        return $transferSemester->union($conditionalSemester)->union($allSemesters);

        // dd($grades);
        // return (new AverageCalculator)->getGradeAverages($grades, );
    }

    public function addSemesterInfo($grades)
    {
        $allSemesters = $grades->map(function($s){ return $s['grades']->count(); });

        return $grades->map(function ($grades, $semester) use ($allSemesters) {
            $semesterInfo = new Semester();
            if ($semester == 'transfers') {
                $semesterInfo->setAttribute('year', '');
                $semesterInfo->setAttribute('semester_name', __('transcript.sections.transferred_courses'));
//                $semesterInfo->semester_name = $semesterInfo->name;
//                $semesterInfo->semester_name_en = 'Transfers';
            } elseif ($semester == 'conditional') {
                $semesterInfo->setAttribute('year', '');
                /*
                $semesterInfo->name = trans('transcript.sections.conditional_courses');
                $semesterInfo->semester_name = trans('transcript.sections.conditional_courses', [], 'sq_AL');
                $semesterInfo->semester_name_en = trans('transcript.sections.conditional_courses', [], 'en');
                */
                $semesterInfo->setAttribute('year', '');
                $semesterInfo->setAttribute('semester_name', __('transcript.sections.conditional_courses'));
//                $semesterInfo->semester_name = $semesterInfo->name;
            } elseif ($semester == 'normal') {
                /*
                $semesterInfo->year = '';
                $semesterInfo->name = trans('transcript.sections.grades');
                $semesterInfo->semester_name = trans('transcript.sections.grades', [], 'sq_AL');
                $semesterInfo->semester_name_en = trans('transcript.sections.grades', [], 'en');
                */
                $semesterInfo->setAttribute('year', '');
                if ($allSemesters->get('transfers') > 0 && $allSemesters->get('conditional') > 0) {
                    $semesterInfo->setAttribute('semester_name', __('transcript.sections.program_courses_in_beder') );
                } elseif ($allSemesters->get('transfers') > 0) {
                    $semesterInfo->setAttribute('semester_name', __('transcript.sections.courses_in_beder') );
                } elseif ($allSemesters->get('conditional') > 0) {
                    $semesterInfo->setAttribute('semester_name', __('transcript.sections.program_courses') );
                }
                else{
                    $semesterInfo->setAttribute('semester_name', '');
                }

//                $semesterInfo->semester_name = $semesterInfo->name;
            }
            $semesterInfo->setAttribute('key', $semester);
            $grades['semester'] = $semesterInfo;
            return $grades;
        });
    }
}
