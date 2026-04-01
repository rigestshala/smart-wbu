<?php

namespace App\Pipelines;

use App\Facades\EvaluationSystem;
use App\Services\WBU\AverageCalculator;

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
  private $calculationMatrix = ['overfour' => 'credit', 'overten' => 'ects'];

  public function setCalculationMatrix($cm)
  {
      $this->calculationMatrix = $cm;
      return $this;
  }
  
  public function selectEvaluationSystem(Student $student )
  {
    $this->student = $student;
    $this->evaluationSystem = EvaluationSystem::student($student);
    return $student;
  }
  
  public function getFinalGrades( Student $student )
  {
    // $this->student = $student;
    $grades =  $student->finalGrades;

    if(count($grades) > 0 && false) {
      $grades[] = $grades[0];
      $grades[] = $grades[0];
      $grades[] = $grades[0];
      $grades[] = $grades[0];
      $grades[] = $grades[0];
      $grades[] = $grades[0];
    }
    return $grades;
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
      // $code = $grade->course->code;
      $code = \App\Models\Course::find($grade->course_id)?->code;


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
    // TODO: use course version ids below
    $groupedByCourseCode =  $grades->groupBy('courseCode');

    $groupedByCourseCode->transform(function ($grades) {

      $grades->transform(function ($grade, $index) {
          // The first grade in the sorted list is not a repeat
          $repeat = ($index > 0); // All subsequent grades are repeats
          $grade->setAttribute('repeat', $repeat);
          return $grade;
      });

      return $grades;
    });

    // dd($groupedByCourseCode['HSM 105']);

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
    $normalGrades = $grades->get('normal');
    // $grades->pop('normal');

    $groupedBySemesterGrades = $normalGrades->groupBy('exam_session_id')->sortKeys();

    if($this->student->reg_date < '2020-01-01'){
      $semesterIds = $groupedBySemesterGrades->keys();
      $semesters = Semester::find($semesterIds)->sortBy('start_date_' . $this->student->studyProgram->type);
      $groupedBySemesterGrades = $semesters->mapWithKeys(fn($s) => [$s->id => $groupedBySemesterGrades[$s->id]]);    // $groupedBySemesterGrades = $groupedBySemesterGrades->filter(fn($v, $k) => $k < 77);
    }

    // $allSemesters = $grades->union($groupedBySemesterGrades);
    $allSemesters = collect(['transfers' => $grades->get('transfers')]);

    // $_fakeSemester = $groupedBySemesterGrades->first();
    // $fakeSemester = [];

    // for($i = 0; $i < 36; $i++){
    //   $fakeSemester[] = $_fakeSemester->last();
    // }

    // $groupedBySemesterGrades = collect([ 1 => $fakeSemester]);
    
    $allSemesters = $allSemesters->union($groupedBySemesterGrades);
    // dd($groupedBySemesterGrades);
    
    return $allSemesters;
  }

  public function addSemesterAverages( $grades )
  {
    $allSemesters = AverageCalculator::getGradeAverages( $grades->except('transfers') , $this->calculationMatrix);
    $transferSemester = AverageCalculator::getGradeAverages( $grades->only('transfers') , $this->calculationMatrix);
    return $transferSemester->union($allSemesters);
  }

  public function addSemesterInfo( $grades )
  {
    $ret = $grades->map( function($grades, $semester) {
      if($semester == 'transfers' )
      {
        $semesterInfo = new Semester();
        $semesterInfo->year = \App\Models\AcademicYear::where('end_date', '>', $this->student->reg_date)->orderBy('start_date')->first()->name;
        $semesterInfo->name = 'Lëndët e Transferuara';
        $semesterInfo->semester_name = 'Lëndët e Transferuara';
        $semesterInfo->semester_name_en = 'Transfered Courses';
      }
      else {
        $semesterInfo = Semester::find($semester);
      }
      $grades['semester'] = $semesterInfo;
      return $grades;
    });
    // dd($ret);
    return $ret;
  }

}
