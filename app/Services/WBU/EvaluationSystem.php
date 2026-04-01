<?php

namespace App\Services\WBU;

use App\Contracts\EvaluationSystem as EvaluationSystemContract;
use App\Models\StudentTransferCourse;

class EvaluationSystem implements EvaluationSystemContract
{

    private $curriculaYear;
    private $studyProgramId;
    private $programType;
    private $configuration;
    private $student;
    private $curriculum;

    public $passed;
    public $excellent;
    public $letter;
    public $overten;
    public $overfour;
    public $countPoint;
    public $countCredit;

    public function student($student)
    {
        $this->student = $student;
        $this->curriculum = $student->curriculum;
        return $this;
    }

    public function pointsToLetter($points, $student, $customEvaluation = null){
        $curriculum = $student->curriculum;

        $this->curriculaYear = $curriculum->start_year;
        $this->studyProgramId = $curriculum->study_program_id;
        $this->programType = $student->studyProgram->type;

        if ($customEvaluation) $this->configuration = collect($customEvaluation);
        else $this->configuration = collect($this->getConfiguration());

        $entry = $this->getNormalConfigEntry((object)['grade_point' => $points]);
        return $entry['letter'] ?? null;
    }

    public function overfour($points, $student, $customEvaluation = null){
        $curriculum = $student->curriculum;

        $this->curriculaYear = $curriculum->start_year;
        $this->studyProgramId = $curriculum->study_program_id;
        $this->programType = $student->studyProgram->type;

        if ($customEvaluation) $this->configuration = collect($customEvaluation);
        else $this->configuration = collect($this->getConfiguration());

        $entry = $this->getNormalConfigEntry((object)['grade_point' => $points]);
        return $entry['overfour'] ?? null;
    }

    public function overten($points, $student, $customEvaluation = null){
        $curriculum = $student->curriculum;

        $this->curriculaYear = $curriculum->start_year;
        $this->studyProgramId = $curriculum->study_program_id;
        $this->programType = $student->studyProgram->type;

        if ($customEvaluation) $this->configuration = collect($customEvaluation);
        else $this->configuration = collect($this->getConfiguration());

        $entry = $this->getNormalConfigEntry((object)['grade_point' => $points]);
        return $entry['overten'] ?? null;
    }

    public function pointsFromLetter($student, $letter) {
        $curriculum = $student->curriculum;

        $this->curriculaYear = $curriculum->start_year;
        $this->studyProgramId = $curriculum->study_program_id;
        $this->programType = $student->studyProgram->type;

        $this->configuration = collect($this->getConfiguration());

        $entry = $this->getNormalConfigEntryFromLetter( (object) (['grade_letter' => $letter]));

        return collect([
            'passed' => $entry->get('is_pass'),
            'overfour' => $entry->get('overfour'),
            'overten' => max(round($entry->get('overten')), 4), // no grades less than ,
            'letter' => $entry->get('letter'),
        ])->merge($entry);
    }

    public function grade($grade, $customEvaluation = null)
    {
        $student = $this->student ?: $grade->student;
        $curriculum = $this->curriculum ?: $student->curriculum;

        $this->curriculaYear = $curriculum->start_year;
        $this->studyProgramId = $curriculum->study_program_id;
        $this->programType = $student->studyProgram->type;

        if ($customEvaluation) $this->configuration = collect($customEvaluation);
        else $this->configuration = collect($this->getConfiguration());

        if ($grade->grade_type === false || get_class($grade) == StudentTransferCourse::class) {
            $entry = $this->getSpecialConfigEntry($grade);
        } else {
            $entry = $this->getNormalConfigEntry($grade);
        }

        $overtenGrade = $entry->get('overten');

        $grade->setAttribute('evaluation', [
            'passed' => $entry->get('is_pass'),
            'overfour' => $entry->get('overfour'),
            'overten' => $grade->grade_type === false ?  $overtenGrade : round(max($overtenGrade ?? 0, 4)), // no grades less than 4,
            'excellent' => $grade->grade_point > 97,
            'letter' => $grade->grade_letter == 'NA' ? 'NA' : $entry->get('letter'),
            'countCredit' => $entry->get('count_credit'),
            'countPoint' => $entry->get('count_point'),
        ]);

        return $grade;
    }

    // ==== PRIVATE FUNCTIONS ====

    private function getNormalConfigEntry($grade)
    {
        $points = $grade->grade_point;
        $evalGrade = collect($this->configuration['normal'])->filter(function ($level) use ($points) {
            return $level['min_point'] <= $points && $level['max_point'] >= $points;
        })->first();

        return collect($evalGrade);
    }

    private function getNormalConfigEntryFromLetter($grade)
    {
        $letter = $grade->grade_letter;
        $evalGrade = collect($this->configuration['normal'])->filter(function ($level) use ($letter) {
            return $level['letter'] == $letter;
        })->first();

        return collect($evalGrade);
    }

    private function getSpecialConfigEntry($grade)
    {
        $letter = $grade->grade_letter;
        
        $evalGrade = collect($this->configuration['special'])->filter(function ($level) use ($letter) {
            return $level['letter'] == $letter;
        })->first();


        // Ensure evalGrade is an array, initialize if null
        if (!is_array($evalGrade)) {
            $evalGrade = [];
        }
        // dd([get_class($grade), StudentTransferCourse::class]);
        if ( get_class($grade) == StudentTransferCourse::class) {
            if ($grade->grade_letter == 'T') {
                // NOTE: !!!Resolve grade if student had internal transfer!!!
                // TODO: Should be refactored

                $otherStudent = \App\Models\Student::where([
                    'first_name' => $grade->student->first_name,
                    'last_name' => $grade->student->last_name,
                    'birthdate' => $grade->student->birthdate,
                    // 'program_type_id' => $grade->student->program_type_id,
                ])
                ->where('number', '<>', $grade->student->number)
                ->first();

                if($otherStudent) {
                    $otherGrade = $otherStudent
                        ->finalGrades
                        ->filter(function ($g) use ($grade) {
                            return $g->course->course_code == $grade->course->course_code;
                        })
                        ->sortByDesc('final_grade_id')
                        ->first();

                    if ($otherGrade) {
                        $grade->setAttribute('grade_point', $otherGrade->grade_point);
                        $evalGrade['other'] = $grade;
                    }
                }
            }

            
            if($grade->grade_letter != 'T'){
                $tempEvalGrade = $this->getNormalConfigEntryFromLetter($grade)->toArray();
                if (empty($tempEvalGrade)) {
                    // If empty, skip the rest of the code
                    if (isset($evalGrade['letter'])) {
                        $evalGrade['letter'] = $evalGrade['letter'] . (strlen($evalGrade['letter']) == 1 ? '&nbsp;' : '') . '&nbsp;(T)';
                    } else {
                        // If no letter exists, set it from the grade's letter
                        // $evalGrade['letter'] = $evalGrade->grade_letter . (strlen($evalGrade->grade_letter) == 1 ? '&nbsp;' : '') . '&nbsp;(T)';
                        $evalGrade['letter'] = $grade->grade_letter . (strlen($grade->grade_letter) == 1 ? '&nbsp;' : '') . '&nbsp;(T)';
                    }
    
                    return collect($evalGrade); // Return whatever evalGrade is at this point
                }

                if (!isset($tempEvalGrade['letter'])) {
                    $tempEvalGrade = $evalGrade;
                }
            
                // Assign the tempEvalGrade array to evalGrade
                $evalGrade = $tempEvalGrade;
            
                // If the letter exists, modify it accordingly
                if (isset($evalGrade['letter'])) {
                    $evalGrade['letter'] = $evalGrade['letter'] . (strlen($evalGrade['letter']) == 1 ? '&nbsp;' : '') . '&nbsp;(T)';
                } else {
                    // If no letter exists, set it from the grade's letter
                    $evalGrade['letter'] = $evalGrade->grade_letter . (strlen($evalGrade->grade_letter) == 1 ? '&nbsp;' : '') . '&nbsp;(T)';
                }
            }
        }
        else if (isset($evalGrade['letter']) && $evalGrade['letter'] == 'NI') {
            $evalGrade['letter'] = $this->getNormalConfigEntry($grade)->get('letter') . ' (NI)';
        }

        return collect($evalGrade);
    }

    private function getConfiguration()
    {

        // TODO:different version based on student graduation date

        // evaluation.beder.<version>.<bachelor|master>.<program_id>.<year>
        $granularityLevels = collect([
            'evaluation.wbu.current',
            $this->programType,
            $this->studyProgramId,
            $this->curriculaYear
        ]);

        $config = null;

        // fallback cascade for the config
        for ($i = $granularityLevels->count(); $i > 2; $i--) {
            // $configPath = $granularityLevels->take($i)->join('.');
            $configPath = $granularityLevels->take($i)->implode('.');
            $config = config($configPath);

            if ($config !== null) return $config;
        }

        // default config
        // return config( $granularityLevels->take(2)->push('default')->join('.') );
        return config($granularityLevels->take(2)->push('default')->implode('.'));
    }
}

?>
