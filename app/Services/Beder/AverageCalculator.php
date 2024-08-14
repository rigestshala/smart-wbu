<?php

namespace App\Services\Beder;

use App\Exceptions\GradeSystemNotFound;

class AverageCalculator
{
  // TODO: make more readable
  private static function getDefaultSemesterInitialValues($base = 'overfour')
  {
    if( !is_array($base)){
      $base = [$base];
    }

    $resultValues = [];
    foreach($base as $b)
    {
      $resultValues = array_merge($resultValues, [
        "attempted_{$b}"                => 0,
        "completed_{$b}"                => 0,
        "average_attempted_{$b}"        => 0,
        "average_completed_{$b}"        => 0,
      ]);
    }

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
    if( !is_array($base)) $base = [$base];

    $gradeSystem = [
      'overfour',
      'overten',
      'point',
    ];

    $weights = [
      'credit',
      'ects',
    ];

    if(!collect($gradeSystem)->intersect($base) == $base) throw new GradeSystemNotFound();
    if(!collect($weights)->contains($weight)) throw new GradeSystemNotFound();
  }

  private static function pruneRepeats( $grades )
  {
      $groupedGrades = $grades->groupBy('courseCode');
      return collect($groupedGrades)->map(function($grades, $key){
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
  public static function getGradeAverages($groupedGrades, $weight = 'ects', $base = 'overfour')
  {
    self::checkParamValidity($weight, $base);

    if( !is_array($base) ) $base = [$base];

    $allGrades = [];
    return $groupedGrades->map(function($unitGrades) use ($weight, $base, &$allGrades){
      $totals = self::getDefaultInitialValues($base);

      // all the courses without repeats
      $allGrades = collect($allGrades)->merge($unitGrades);
      $allGrades = self::pruneRepeats($allGrades);
      
      $averageTypes = [
        'single'      => $unitGrades,
        'cummulative' => $allGrades,
      ];
      
      foreach($averageTypes as $type => $grades){
        foreach($grades as $grade)
        {
          // TODO: Refactor
          $course = $grade->course;
          $coursePassed = $grade->evaluation['passed'];
          
          $countPoints = $grade->evaluation['countPoint'];
          $countCredit = $grade->evaluation['countCredit'];
          
          if( $countPoints ) {
            foreach( $base as $b )
            {
              $p = $grade->evaluation[$b];
              $totals[$type]["attempted_{$b}"] += $p * $course->{$weight};
              if( $coursePassed ) $totals[$type]["completed_{$b}"] += $p * $course->{$weight};
            }
          }
          else
          {
            $totals[$type]['not_in_average_attempted_ects'] += $course->ects;
            $totals[$type]['not_in_average_attempted_credit'] += $course->credit;

            if( $coursePassed ) {
              $totals[$type]['not_in_average_completed_ects'] += $course->ects;
              $totals[$type]['not_in_average_completed_credit'] += $course->credit;
            }
          }

          if( $countCredit ) {
            $ects = $course->ects;
            $credits = $course->credit;
            
            $totals[$type]['attempted_ects'] += $ects;
            $totals[$type]['attempted_credit'] += $credits;
            if( $coursePassed ){
              $totals[$type]['completed_ects'] += $ects;
              $totals[$type]['completed_credit'] += $credits;
            }
          }
        }
      }

      // compute the averages for the unit
      foreach(['single', 'cummulative'] as $mode)
      {
        foreach(['attempted', 'completed'] as $state)
        {
          if($totals[$mode]["{$state}_{$weight}"] == 0){
            foreach($base as $b)
            {
              $totals[$mode]["average_{$state}_{$b}"] = 0;
            }
          } else{
            $realAttemptedCreditOrEcts = $totals[$mode]["{$state}_{$weight}"];
             $realAttemptedCreditOrEcts -= $totals[$mode]["not_in_average_{$state}_{$weight}"];

            foreach($base as $b)
            {
              if($realAttemptedCreditOrEcts == 0) {
                $totals[$mode]["average_{$state}_{$b}"] = 0;
              }
              else {
                $totals[$mode]["average_{$state}_{$b}"] = 
                  $totals[$mode]["{$state}_{$b}"] / $realAttemptedCreditOrEcts;
              }
            }
          }
        }
      }

      $unit = [
        'grades' => $unitGrades,
        'totals' => $totals,
      ];

      return $unit;
    });
    
  }


  public static function getTotals($lastSemester, $transferSemester)
  {
      $lastSemesterTotals = $lastSemester['totals'];
      $transferSemesterTotals = $transferSemester['totals'];

      $transfer_ects   = number_format($transferSemesterTotals['cummulative']['attempted_ects'], 2);
      $transfer_ects_comp   = number_format($transferSemesterTotals['cummulative']['completed_ects'], 2);
      $transfer_credit = number_format($transferSemesterTotals['cummulative']['attempted_credit'], 2);
      $transfer_credit_comp = number_format($transferSemesterTotals['cummulative']['completed_credit'], 2);
      $transfer_overten_average = number_format($transferSemesterTotals['cummulative']['average_completed_overten'], 2);
      $transfer_overfour_average = number_format($transferSemesterTotals['cummulative']['average_completed_overfour'], 2);

      $total_ects = number_format($lastSemesterTotals['single']['attempted_ects'], 2);
      $total_ects_comp = number_format($lastSemesterTotals['single']['completed_ects'], 2);
      $total_credit = number_format($lastSemesterTotals['single']['completed_credit'], 2);
      $total_credit_comp = number_format($lastSemesterTotals['single']['attempted_credit'], 2);
      $total_overten_average = number_format($lastSemesterTotals['single']['average_completed_overten'], 2);
      $total_overfour_average = number_format($lastSemesterTotals['single']['average_completed_overfour'], 2);

      $overall_ects = number_format($lastSemesterTotals['cummulative']['attempted_ects'], 2);
      $overall_ects_comp = number_format($lastSemesterTotals['cummulative']['completed_ects'], 2);
      $overall_credit = number_format($lastSemesterTotals['cummulative']['completed_credit'], 2);
      $overall_credit_comp = number_format($lastSemesterTotals['cummulative']['attempted_credit'], 2);
      $overall_overten_average = number_format($lastSemesterTotals['cummulative']['average_completed_overten'], 2);
      $overall_overfour_average = number_format($lastSemesterTotals['cummulative']['average_completed_overfour'], 2);

      return compact(
        'transfer_ects',
        'transfer_ects_comp',
        'transfer_credit',
        'transfer_credit_comp',
        'transfer_overten_average',
        'transfer_overfour_average',
        'total_ects',
        'total_ects_comp',
        'total_credit',
        'total_credit_comp',
        'total_overten_average',
        'total_overfour_average',
        'overall_ects',
        'overall_ects_comp',
        'overall_credit',
        'overall_credit_comp',
        'overall_overten_average',
        'overall_overfour_average'
      );
  }
}
