<?php

namespace App\Services\Beder;

use App\Exceptions\GradeSystemNotFound;

class AverageCalculator
{
  // TODO: make more readable
  const BASES = ['overfour', 'overten']; //, 'point'];
  const WEIGHTS = ['credit', 'ects'];

  private static function getDefaultSemesterInitialValues($base = 'overfour')
  {
    if( !is_array($base)){
      $base = [$base];
    }

    $resultValues = collect($base)->flatMap(function ($b) {
      return [
          "attempted_{$b}"                => 0,
          "completed_{$b}"                => 0,
          "average_attempted_{$b}"        => 0,
          "average_completed_{$b}"        => 0,
      ];
    })->toArray();

    $initialValues = [
      'attempted_ects'                  => 0,
      'completed_ects'                  => 0,
      'attempted_credit'                => 0,
      'completed_credit'                => 0,
      'not_in_average_attempted_ects'   => 0,
      'not_in_average_completed_ects'   => 0,
      'not_in_average_attempted_credit' => 0,
      'not_in_average_completed_credit' => 0,
    ];

    return array_merge($initialValues, $resultValues);
  }

  private static function getDefaultInitialValues($base)
  {
    return [
      'single' => self::getDefaultSemesterInitialValues($base),
      'cummulative' => self::getDefaultSemesterInitialValues($base),
    ];
  }

  private static function checkParamValidity($weight, $base)
  {
    if (!is_array($base)) {
        $base = [$base];
    }

    if (!collect(self::BASES)->intersect($base)->count()) {
      throw new GradeSystemNotFound("Invalid grading system: " . implode(', ', $base));
    }

    if (!in_array($weight, self::WEIGHTS)) {
        throw new GradeSystemNotFound("Invalid weight: " . $weight);
    }
  }

  private static function pruneRepeats( $grades )
  {
    return $grades->groupBy('courseCode')->map(function ($grades) {
      return $grades->sortBy('id')->last();
    });
  }

  /**
   * Compute averages of 'units' (semesters, modules, etc.) of grades
   * that come with an attribute of 'courseCode' and 'evaluation'. 
   * Reorganise the unit to contain [
   *   'grades' => ...,
   *   'totals' => ...
   * ]
   * 
   * @return array 
   */
  public static function getGradeAverages($groupedGrades, $calculationMatrix = ['overfour' => 'credit', 'overten' => 'ects'])  //$weight = 'ects', $base = 'overfour')
  {

    // self::checkParamValidity($weight, $base);

    // if( !is_array($base) ) $base = [$base];
    // $calculationMatrix = ['overfour' => 'ects', 'overten' => 'ects'];
    $allGrades = [];
    return $groupedGrades->map(function($unitGrades) use ($calculationMatrix, &$allGrades){
      
      $totals = self::getDefaultInitialValues(array_keys($calculationMatrix));
      $allGrades = collect($allGrades)->merge($unitGrades);
      $allGrades = self::pruneRepeats($allGrades);
      $averageTypes = [
        'single'      => $unitGrades,
        'cummulative' => $allGrades,
      ];

      // dd($calculationMatrix);
      // foreach($calculationMatrix as $base => $weight) {
        foreach($averageTypes as $type => $grades){
          foreach($grades as $grade)
          {

            // dd($base, $weight, $type, $grade);
            // TODO: Refactor
            $course = $grade->course;
            $coursePassed = $grade->evaluation['passed'];
            
            $countPoints = $grade->evaluation['countPoint'];
            $countCredit = $grade->evaluation['countCredit'];
            
            if( $countCredit ) {
              // foreach( $base as $b )
              // {
                foreach(self::BASES as $base){
                  $p = $grade->evaluation[$base];
                // if($base === 'overten') dd([$base, $weight]);

                // dd($base);
                  $weight = $calculationMatrix[$base];
                  $totals[$type]["attempted_{$base}"] += $p * $course->{$weight};
                  if( $coursePassed ) $totals[$type]["completed_{$base}"] += $p * $course->{$weight};
                }
              // }
            }
  
            if( !$countPoints )
            {
              foreach(self::WEIGHTS as $weight){
                $totals[$type]["not_in_average_attempted_{$weight}"] += $course->{$weight};
                // $totals[$type]['not_in_average_attempted_credit'] += $course->credit;
    
                if( $coursePassed ) {
                  // $totals[$type]['not_in_average_completed_ects'] += $course->ects;
                  $totals[$type]["not_in_average_completed_{$weight}"] += $course->{$weight};
                }
              }
            }
  
            if( $countCredit ) {
              $ects = $course->ects;
              $credits = $course->credit;
              
              foreach(self::WEIGHTS as $weight){
                $totals[$type]["attempted_{$weight}"] += $course->{$weight};
                if( $coursePassed ){
                  $totals[$type]["completed_{$weight}"] += $course->{$weight};
                  // $totals[$type]['completed_credit'] += $credits;
                }

              }
              // $totals[$type]['attempted_credit'] += $credits;
            }
          }
        }      
  
        // compute the averages for the unit
        foreach(['single', 'cummulative'] as $mode)
        {
          foreach(['attempted', 'completed'] as $state)
          {
            foreach(self::BASES as $base) 
            {
              $weight = $calculationMatrix[$base];
              
              $realAttemptedCreditOrEcts = $totals[$mode]["{$state}_{$weight}"];
              $realAttemptedCreditOrEcts -= $totals[$mode]["not_in_average_{$state}_{$weight}"];
  
                if($realAttemptedCreditOrEcts == 0) {
                  $totals[$mode]["average_{$state}_{$base}"] = 0;
                }
                else {
                  $totals[$mode]["average_{$state}_{$base}"] = 
                    $totals[$mode]["{$state}_{$base}"] / $realAttemptedCreditOrEcts;
                }
              }
              
            }
            // if($grades->count() > 9){
            //   dd($totals[$mode], $weight, $base);
            // }

                // }
        }
  
        // if($grades->count() > 9){
        //   dd([$totals, $grades]);
        // }  

        $unit = [
          'grades' => $unitGrades,
          'totals' => $totals,
        ];
      // }

      // all the courses without repeats
      // dd($unit);
      return $unit;
    });
    
  }


  public static function getTotals($lastSemester, $transferSemester, $calculationMatrix = ['overten' => 'ects', 'overfour' => 'credit'])
  {
    // if(request()->has('test') || request()->has('test2')){
    //      dd($lastSemester, $transferSemester);
    // }
    // $calculationMatrix = ['overfour' => 'ects', 'overten' => 'ects'];

      $defaultSemester = self::getDefaultSemesterInitialValues(array_keys($calculationMatrix));
      if($lastSemester === null){
        $lastSemester = ['totals' => ['single' => $defaultSemester, 'cummulative' => $defaultSemester]];
      }
      if($transferSemester === null){
        $transferSemester = ['totals' => ['single' => $defaultSemester, 'cummulative' => $defaultSemester]];
      }

      $lastSemesterTotals = $lastSemester['totals'] ?? $lastSemester['total'];
      $transferSemesterTotals = $transferSemester['totals'] ?? $transferSemester['total'];

      $transfer_ects   = $transferSemesterTotals['cummulative']['attempted_ects'];
      $transfer_ects_comp   = $transferSemesterTotals['cummulative']['completed_ects'];
      $transfer_credit = $transferSemesterTotals['cummulative']['attempted_credit'];
      $transfer_credit_comp = $transferSemesterTotals['cummulative']['completed_credit'];
      $transfer_overten_average = $transferSemesterTotals['cummulative']['average_attempted_overten'];
      $transfer_overfour_average = $transferSemesterTotals['cummulative']['average_attempted_overfour'];

      $transfer_not_in_average_ects = $transferSemesterTotals['cummulative']['not_in_average_attempted_ects'];
      $transfer_not_in_average_ects_comp = $transferSemesterTotals['cummulative']['not_in_average_completed_ects'];
      $transfer_not_in_average_credit = $transferSemesterTotals['cummulative']['not_in_average_attempted_credit'];
      $transfer_not_in_average_credit_comp = $transferSemesterTotals['cummulative']['not_in_average_completed_credit'];

      $total_ects = $lastSemesterTotals['cummulative']['attempted_ects'];
      $total_ects_comp = $lastSemesterTotals['cummulative']['completed_ects'];
      $total_credit = $lastSemesterTotals['cummulative']['attempted_credit'];
      $total_credit_comp = $lastSemesterTotals['cummulative']['completed_credit'];
      $total_overten_average = $lastSemesterTotals['cummulative']['average_attempted_overten'];
      $total_overfour_average = $lastSemesterTotals['cummulative']['average_attempted_overfour'];

      $total_not_in_average_ects = $lastSemesterTotals['cummulative']['not_in_average_attempted_ects'];
      $total_not_in_average_ects_comp = $lastSemesterTotals['cummulative']['not_in_average_completed_ects'];
      $total_not_in_average_credit = $lastSemesterTotals['cummulative']['not_in_average_attempted_credit'];
      $total_not_in_average_credit_comp = $lastSemesterTotals['cummulative']['not_in_average_completed_credit'];

      $total_ects = $total_ects - $total_not_in_average_ects;
      $total_ects_comp = $total_ects_comp - $total_not_in_average_ects_comp;
      $total_credit = $total_credit - $total_not_in_average_credit;
      $total_credit_comp = $total_credit_comp - $total_not_in_average_credit_comp;

      $overall_ects = $total_ects + $transfer_ects;
      $overall_ects_comp = $total_ects_comp + $transfer_ects_comp;
      $overall_credit = $total_credit + $transfer_credit;
      $overall_credit_comp = $total_credit_comp + $transfer_credit_comp;

      foreach($calculationMatrix as $base => $weight){
        // if(request()->has('test')) dd(${"total_".$base."_average"} , ${"total_".$weight} , ${"total_not_in_average_" . $weight} , ${"transfer_not_in_average_" . $weight});
        // 
        $total_grade_points = (${"total_".$base."_average"} * (${"total_".$weight} - ${"total_not_in_average_" . $weight}));
        $transfer_grade_points = (${"transfer_".$base."_average"} * (${"transfer_".$weight} - ${"transfer_not_in_average_" . $weight}));
        $overall_grade_points = $total_grade_points + $transfer_grade_points;

        // $overall_weight = ${"overall_" . $weight} ;

        // if(request()->has('test')) {
        $overall_weight = ${"overall_" . $weight} - ${"total_not_in_average_" . $weight} - ${"transfer_not_in_average_" . $weight};
        // }

        ${"total_grade_points_" . $base} = $total_grade_points;
        ${"transfer_grade_points_" . $base} = $transfer_grade_points;
        ${"overall_grade_points_" . $base} = $overall_grade_points;

        if($overall_weight == 0) ${"overall_". $base ."_average"} = 0;
        else ${"overall_". $base ."_average"} = $overall_grade_points / $overall_weight;
      }

      return [
        'transfer_ects' => number_format($transfer_ects ?? 0, 2),
        'transfer_ects_comp' => number_format($transfer_ects_comp ?? 0, 2),
        'transfer_credit' => number_format($transfer_credit ?? 0, 2),
        'transfer_credit_comp' => number_format($transfer_credit_comp ?? 0, 2),
        'transfer_overten_average' => number_format($transfer_overten_average ?? 0, 2),
        'transfer_overfour_average' => number_format($transfer_overfour_average ?? 0, 2),
        'total_ects' => number_format($total_ects ?? 0, 2),
        'total_ects_comp' => number_format($total_ects_comp ?? 0, 2),
        'total_credit' => number_format($total_credit ?? 0, 2),
        'total_credit_comp' => number_format($total_credit_comp ?? 0, 2),
        'total_overten_average' => number_format($total_overten_average ?? 0, 2),
        'total_overfour_average' => number_format($total_overfour_average ?? 0, 2),
        'overall_ects' => number_format($overall_ects ?? 0, 2),
        'overall_ects_comp' => number_format($overall_ects_comp ?? 0, 2),
        'overall_credit' => number_format($overall_credit ?? 0, 2),
        'overall_credit_comp' => number_format($overall_credit_comp ?? 0, 2),
        'overall_overten_average' => number_format($overall_overten_average ?? 0, 2),
        'overall_overfour_average' => number_format($overall_overfour_average ?? 0, 2),
        'total_grade_points_overfour' => number_format($total_grade_points_overfour?? 0, 2),
        'transfer_grade_points_overfour' => number_format($transfer_grade_points_overfour ?? 0, 2),
        'overall_grade_points_overfour' => number_format($overall_grade_points_overfour ?? 0, 2),
        'total_grade_points_overten' => number_format($total_grade_points_overten ?? 0, 2),
        'transfer_grade_points_overten' => number_format($transfer_grade_points_overten ?? 0, 2),
        'overall_grade_points_overten' => number_format($overall_grade_points_overten ?? 0, 2),
      ];
  }
}
