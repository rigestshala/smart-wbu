<?php

namespace App\Services\WBU\Transcript\DetailedTranscript;

class TranscriptLayoutPageSemester
{
    public static function getSemesterHeightMap($entries)
    {
        $semestersHeightMap = collect($entries)->map(function ($entry) {
            // ['semester_id' => $semester_id, 'course' => $courses, 'totals' => $totals, 'name' => $name, 
            // 'name_sh' => $name_sh, 'year' => $year, 'general_total' => $general_total,] = $entry;
            extract($entry);
            // $grades = collect($courses)->flatten(1);
            // $grades = $grades->merge($grades)->merge($grades);
            // dd($grades);
            // if($semester->name !== 'Lëndët e Transferuara') dd($semester);
            return [
                'height'        => self::getSemesterHeight($grades),
                'semester'      => ($semester?->year ?? $semester?->academicYear?->name) . ' / ' . $semester->name, //(app()->getLocale() == 'sq' ? $semester->name_sh : $semester->name),
                'semesterId'    => $semester->id,
                'grades'        => $grades,
                'total'         => $totals,
                'general_total' => $totals['cummulative'],
            ];
        });

        return $semestersHeightMap;
    }

    private static function getSemesterHeight($grades)
    {
        $coursesCount = collect($grades)->count();

        $semesterHeight = 0;

        if($coursesCount > 0) {
            $semesterHeight += self::getSemesterTitleHeight();
            $semesterHeight += self::getCoursesHeight($coursesCount);
            $semesterHeight += self::getSemesterTotalsHeight();
        }

        return $semesterHeight;
    }

    private static function getSemesterTitleHeight()
    {
        return config('transcript.semester_title_height');
    }

    private static function getCoursesHeight($courseCount)
    {
        $semesterCourseHeight = config('transcript.semester_course_height');

        return $semesterCourseHeight * $courseCount;
    }

    private static function getSemesterTotalsHeight()
    {
        return config('transcript.semester_totals_height');
    }
}
