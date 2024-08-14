<?php

namespace App\Services\Beder\Transcript\TranscriptPreReorganisation;

class TranscriptLayoutPageSemester
{
    public static function getSemesterHeightMap($entries)
    {
        $semestersHeightMap = collect($entries)->map(function ($entry) {
            // ['semester_id' => $semester_id, 'course' => $courses, 'totals' => $totals, 'name' => $name, 
            // 'name_sh' => $name_sh, 'year' => $year, 'general_total' => $general_total,] = $entry;
            extract($entry);
            $grades = collect($courses)->flatten(1);
            // $grades = $grades->merge($grades)->merge($grades);
            // dd($grades);
            return [
                'height'        => self::getSemesterHeight($grades),
                'semester'      => $year . ' / ' . (app()->getLocale() == 'sq' ? $name_sh : $name),
                'semesterId'    => $semester_id,
                'grades'        => $grades,
                'total'         => $total,
                'general_total' => $general_total,
            ];
        });

        return $semestersHeightMap;
    }

    private static function getSemesterHeight($grades)
    {
        $coursesCount = collect($grades)->count();

        $semesterHeight = 0;

        $semesterHeight += self::getSemesterTitleHeight();
        $semesterHeight += self::getCoursesHeight($coursesCount);
        $semesterHeight += self::getSemesterTotalsHeight();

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
