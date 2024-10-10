<?php

namespace App\Services;

use App\Models\Course;
use App\Models\CourseDefinitionVersion;

class CourseService
{
    public function createNewCourse($courseVersionId, $courseComment)
    {
        $courseVersion = CourseDefinitionVersion::findOrFail($courseVersionId);
        $sectionOrderCount = Course::query()
            ->where('semester_id', app()->currentSemester->id)
            ->where('code', $courseVersion->code)
            ->whereNull('deleted_at')
            ->max('section_order');

        return Course::create([
            'semester_id' => app()->currentSemester->id,
            'department_id' => $courseVersion->department_id,
            'code' => $courseVersion->code,
            'name' => $courseVersion->name,
            'name_en' => $courseVersion->name_en,
            'type' => $courseVersion->curriculaVersionCourses->sortByDesc('id')->first()?->type,
            'section_order' => $sectionOrderCount + 1,
            'lecture_hour_per_week' => $courseVersion->lecture_hour_per_week,
            'seminar_hour_per_week' => $courseVersion->seminar_hour_per_week,
            'lab_hour_per_week' => $courseVersion->lab_hour_per_week,
            'credit' => $courseVersion->credit,
            'ects' => $courseVersion->ects,
            'comment' => ucfirst(trim($courseComment)),
        ]);
    }
}
