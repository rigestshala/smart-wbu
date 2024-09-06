<?php

namespace App\Services\Beder\Transcript\TranscriptCurrent;

class TranscriptLayoutPageSemester
{
    public static function getSemesterHeightMap($entries)
    {
        $semestersHeightMap = collect($entries)->map(function ($entry) {
            // ['semester_id' => $semester_id, 'course' => $courses, 'totals' => $totals, 'name' => $name, 
            // 'name_sh' => $name_sh, 'year' => $year, 'general_total' => $general_total,] = $entry;
            extract($entry);

            // ['year' => $year, 'semester_name' => $semester_name, 'key' => $key, ...] = $semester;
            $semesterName = is_array($semester) ? $semester['semester_name'] : $semester?->semester_name; //__("transcripts/current.semester_names.{$semester['key']}");
            // $semesterName = __("transcripts/current.semester_names.{$semester['key']}");

            // $grades = $grades->merge($grades)->merge($grades);
            // dd($grades);
            return [
                'height'        => self::getSemesterHeight($grades),
                'semester'      => $semesterName,
                'semesterId'    => $semester_id ?? 0,
                'grades'        => $grades,
                'total'         => $totals,
                'general_total' => $totals,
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
