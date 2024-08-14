<?php

namespace App\Services\Beder;

use App\Contracts\EvaluationSystem as EvaluationSystemContract;
use App\Models\StudentTransferGrade;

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

        if ($grade->is_special) {
            $entry = $this->getSpecialConfigEntry($grade);
        } else {
            $entry = $this->getNormalConfigEntry($grade);
        }

        $grade->setAttribute('evaluation', [
            'passed' => $entry->get('is_pass'),
            'overfour' => $entry->get('overfour'),
            'overten' => max(round($entry->get('overten')), 4), // no grades less than ,
            'excellent' => $grade->grade_point > 97,
            'letter' => $entry->get('letter'),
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

        if ( get_class($grade) == StudentTransferGrade::class) {
            if ($grade->grade_letter == 'T') {
                // NOTE: !!!Resolve grade if student had internal transfer!!!
                // TODO: Should be refactored

                $otherStudent = \App\Models\Student::where([
                    'student_name' => $grade->student->student_name,
                    'student_surname' => $grade->student->student_surname,
                    'student_birthdate' => $grade->student->student_birthdate,
                    'program_type_id' => $grade->student->program_type_id,
                ])
                    ->where('student_no', '<>', $grade->student->student_no)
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
    //                    $grade = $otherGrade;
                        $grade->setAttribute('grade_point', $otherGrade->grade_point);
                        $evalGrade['other'] = $grade;
                    }
                }
            }
            if($grade->grade_letter != 'T'){
                $evalGrade = $this->getNormalConfigEntryFromLetter($grade)->toArray();
                $evalGrade['letter'] = $evalGrade['letter'] . ' (T)';
            }
        }

        else if ($evalGrade['letter'] == 'NI') {
            $evalGrade['letter'] = $this->getNormalConfigEntry($grade)->get('letter') . ' (NI)';
        }

        return collect($evalGrade);
    }

    private function getConfiguration()
    {

        // TODO:different version based on student graduation date

        // evaluation.beder.<version>.<bachelor|master>.<program_id>.<year>
        $granularityLevels = collect([
            'evaluation.beder.current',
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
