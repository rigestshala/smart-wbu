<?php

namespace App\Pipelines;

use App\Facades\EvaluationSystem;
use App\Services\Beder\AverageCalculator;

use App\Models\Student;
use App\Models\Semester;

class DetailedTranscriptPipeline extends Pipeline
{

  public $steps = [
    'Select evaluation system',
    'Get final grades',
    'Sort grades by ID',
    'Resolve evaluation',
    'Handle code changes',
    'Resolve repeats',
    'Separate Transfer Courses',
    'Group by semesters',
    'Add semester averages',
    'Add semester info',
  ];

  private $student;
  private $evaluationSystem;

  
  public function selectEvaluationSystem(Student $student )
  {
    $this->student = $student;
    $this->evaluationSystem = EvaluationSystem::student($student);
    return $student;
  }
  
  public function getFinalGrades( Student $student )
  {
    // $this->student = $student;
    return $student->finalGrades;
  }
  
  public function sortGradesById( $grades ) {
    return $grades->sortBy('id');
  }
  
  public function resolveEvaluation( $finalGrades )
  {
    return $finalGrades->map(function($grade) {
      return $this->evaluationSystem->grade( $grade );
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

    return $grades->map( function($grade) use ($codeChanges, $grades) {
      $code = $grade->course->course_code;

      if($codeChanges->has($code))
      {
        $code = $code . '_' .$codeChanges->get($code);
      }
      else if($codeChanges->contains($code))
      {
        $code = $codeChanges->flip()->get($code) . '_' . $code;
      }

      $grade->setAttribute('courseCode', $code);

      return $grade;
    });
  }

  public function resolveRepeats( $grades )
  {
    $groupedByCourseCode =  $grades->groupBy('courseCode');

    $groupedByCourseCode->transform(function( $grades ){
        foreach($grades as $index=>$grade)
        {
          if($index == 0) $repeat = false;
          else $repeat = true;
          
          $grade->setAttribute('repeat', $repeat);
        }
        return $grades;
      });

    return $groupedByCourseCode->flatten();
  }

  public function separateTransferCourses( $grades )
  {
    $transferCourseCodes = $this->student->transferGrades->pluck('courseCode');

    $separatedGrades = $grades->partition(function($grade) use ($transferCourseCodes){
      return $transferCourseCodes->contains( $grade->courseCode );
    });

    return collect([
      'transfers' => $separatedGrades->get(0),
      'normal' => $separatedGrades->get(1),
    ]);
  }

  public function groupBySemesters( $grades )
  {
    // dd($grades);
    $normalGrades = $grades->pop('normal');
    // $normalGrades = $grades['normal'];

    $groupedBySemesterGrades = $normalGrades->groupBy('exam_session_id');

    $allSemesters = $grades->union($groupedBySemesterGrades);

    // dd($allSemesters);

    return $allSemesters;
  }

  public function addSemesterAverages( $grades )
  {
    // dd($grades);
    return AverageCalculator::getGradeAverages( $grades , 'credit', ['overfour', 'overten'] );
  }

  public function addSemesterInfo( $grades )
  {
    dd($grades);
    return $grades->map( function($grades, $semester) {
      if($semester == 'transfers' )
      {
        $semesterInfo = new Semester();
        $semesterInfo->year = '';
        $semesterInfo->name = 'Transfertat';
        $semesterInfo->semester_name = 'Transfertat';
        $semesterInfo->semester_name_en = 'Transfers';
      }
      else {
        $semesterInfo = Semester::find($semester);
      }
      $grades['semester'] = $semesterInfo;
      return $grades;
    });
  }
}
