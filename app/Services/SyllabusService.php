<?php

namespace App\Services;

class SyllabusService
{
    public static function createEmptySyllabusOutlines($course, $lang)
    {
        $outlines = [];

        if ($lang == 'alb') {
            for ($i = 1; $i < config('app.semester_weeks_number'); $i++) {
                $outlines[] = [
                    'syllabus_id' => $course->syllabusAlb->id,
                    'order' => $i,
                ];
            }

            $outlines[] = [
                'syllabus_id' => $course->syllabusAlb->id,
                'text' => 'Provimi Final',
                'order' => config('app.semester_weeks_number')
            ];
        } else {
            for ($i = 1; $i < config('app.semester_weeks_number'); $i++) {
                $outlines[] = [
                    'syllabus_id' => $course->syllabusEn->id,
                    'order' => $i,
                ];
            }

            $outlines[] = [
                'syllabus_id' => $course->syllabusEn->id,
                'text' => 'Final Exam',
                'order' => config('app.semester_weeks_number')
            ];
        }

        return $outlines;
    }
}
