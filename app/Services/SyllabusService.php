<?php

namespace App\Services;
use App\Models\Course;
use App\Models\Personnel;
use Illuminate\Http\Request;
use App\Models\CourseDefinition;
use App\Models\CourseDefinitionVersion;
use App\Models\PersonnelCourse;
use App\Services\SyllabusService;
use Illuminate\Support\Facades\DB;

class SyllabusService
{

    // public function createCourseSyllabus(Course $course, $personnelId)
    // {
    //     $syllabusAlb = [
    //         'semester_id' => app('currentSemester')->id,
    //         'course_id' => $course->id,
    //         'course_desc' => null,
    //         'course_objective' => null,
    //         'lang_id' => 1, // Albanian
    //         'is_locked' => false,
    //         'basic_concepts' => null,
    //         'lecturer_notes' => null
    //     ];

    //     $syllabusEn = [
    //         'semester_id' => app('currentSemester')->id,
    //         'course_id' => $course->id,
    //         'course_desc' => null,
    //         'course_objective' => null,
    //         'lang_id' => 2, // English
    //         'is_locked' => false,
    //         'basic_concepts' => null,
    //         'lecturer_notes' => null
    //     ];

    //     $lecturer = Personnel::findOrFail($personnelId);

    //     // Get the previous course from the same lecturer
    //     $previousCourse = $lecturer->allCourses()
    //         ->where('version_id', $course->version_id)
    //         ->whereNot('semester_id', app('currentSemester')->id)
    //         ->orderByDesc('id')
    //         ->skip(1)
    //         ->take(1)
    //         ->first();

    //     // If lecturer has this course for the first time, then copy from last course with this version id.
    //     if (is_null($previousCourse)) {
    //         $previousCourse = Course::query()
    //             ->where('version_id', $course->version_id)
    //             ->whereNot('semester_id', app('currentSemester')->id)
    //             ->orderByDesc('id')
    //             ->skip(1)
    //             ->take(1)
    //             ->first();
    //     }

    //     // If previous course does not exist
    //     if (is_null($previousCourse)) {
    //         $course->syllabuses()->createMany([$syllabusAlb, $syllabusEn]);

    //         $course->textbooks()->create([
    //             'course_id' => $course->id,
    //             'semester_id' => app('currentSemester')->id,
    //             'textbook' => null,
    //             'order' => 1
    //         ]);

    //         $course->references()->create([
    //             'course_id' => $course->id,
    //             'semester_id' => app('currentSemester')->id,
    //             'reference' => null,
    //             'order' => 1
    //         ]);

    //         $outlinesAlb = self::createEmptySyllabusOutlines($course, 'alb');
    //         $course->syllabusAlb->outlines()->createMany($outlinesAlb);

    //         $outlinesEn = self::createEmptySyllabusOutlines($course, 'en');
    //         $course->syllabusEn->outlines()->createMany($outlinesEn);

    //         $course->syllabusAlb->outcomes()->create([
    //             'syllabus_id' => $course->syllabusAlb->id,
    //             'text' => null,
    //             'order' => 1
    //         ]);
    //         $course->syllabusEn->outcomes()->create([
    //             'syllabus_id' => $course->syllabusEn->id,
    //             'text' => null,
    //             'order' => 1
    //         ]);
    //     } else {
    //         // Fill in the data for Albanian syllabus
    //         $syllabusAlb['course_desc'] = $previousCourse->syllabusAlb?->course_desc;
    //         $syllabusAlb['course_objective'] = $previousCourse->syllabusAlb?->course_objective;
    //         $syllabusAlb['basic_concepts'] = $previousCourse->syllabusAlb?->basic_concepts;
    //         $syllabusAlb['lecturer_notes'] = $previousCourse->syllabusAlb?->lecturer_notes;

    //         // Fill in the data for English syllabus
    //         $syllabusEn['course_desc'] = $previousCourse->syllabusEn?->course_desc;
    //         $syllabusEn['course_objective'] = $previousCourse->syllabusEn?->course_objective;
    //         $syllabusEn['basic_concepts'] = $previousCourse->syllabusEn?->basic_concepts;
    //         $syllabusEn['lecturer_notes'] = $previousCourse->syllabusEn?->lecturer_notes;

    //         // Create Albanian and English syllabus
    //         $course->syllabuses()->createMany([$syllabusAlb, $syllabusEn]);

    //         if ($previousCourse->textbooks->isNotEmpty()) {
    //             $textbooks = $previousCourse->textbooks;
    //             foreach ($textbooks as $textbook) {
    //                 $textbook->semester_id = app('currentSemester')->id;
    //             }
    //             $course->textbooks()->createMany($textbooks->toArray());
    //         } else {
    //             $course->textbooks()->create([
    //                 'course_id' => $course->id,
    //                 'semester_id' => app('currentSemester')->id,
    //                 'textbook' => null,
    //                 'order' => 1
    //             ]);
    //         }

    //         if ($previousCourse->references->isNotEmpty()) {
    //             $references = $previousCourse->references;
    //             foreach ($references as $reference) {
    //                 $reference->semester_id = app('currentSemester')->id;
    //             }
    //             $course->references()->createMany($references->toArray());
    //         } else {
    //             $course->references()->create([
    //                 'course_id' => $course->id,
    //                 'semester_id' => app('currentSemester')->id,
    //                 'reference' => null,
    //                 'order' => 1,
    //             ]);
    //         }

    //         // Create outlines and outcomes for Albanian syllabus
    //         if ($previousCourse->syllabusAlb) {
    //             if ($previousCourse->syllabusAlb->outlines->isNotEmpty()) {
    //                 $course->syllabusAlb->outlines()->createMany($previousCourse->syllabusAlb->outlines->toArray());
    //             } else {
    //                 $outlinesAlb = self::createEmptySyllabusOutlines($course, 'alb');
    //                 $course->syllabusAlb->outlines()->createMany($outlinesAlb);
    //             }

    //             if ($previousCourse->syllabusAlb->outcomes->isNotEmpty()) {
    //                 $course->syllabusAlb->outcomes()->createMany($previousCourse->syllabusAlb->outcomes->toArray());
    //             } else {
    //                 $course->syllabusAlb->outcomes()->create([
    //                     'syllabus_id' => $course->syllabusAlb->id,
    //                     'text' => null,
    //                     'order' => 1
    //                 ]);
    //             }
    //         } else {
    //             $outlinesAlb = self::createEmptySyllabusOutlines($course, 'alb');
    //             $course->syllabusAlb->outlines()->createMany($outlinesAlb);
    //             $course->syllabusAlb->outcomes()->create([
    //                 'syllabus_id' => $course->syllabusAlb->id,
    //                 'text' => null,
    //                 'order' => 1
    //             ]);
    //         }

    //         // Create outlines and outcomes for English syllabus
    //         if ($previousCourse->syllabusEn) {
    //             if ($previousCourse->syllabusEn->outlines->isNotEmpty()) {
    //                 $course->syllabusEn->outlines()->createMany($previousCourse->syllabusEn->outlines->toArray());
    //             } else {
    //                 $outlinesEn = self::createEmptySyllabusOutlines($course, 'en');
    //                 $course->syllabusEn->outlines()->createMany($outlinesEn);
    //             }

    //             if ($previousCourse->syllabusEn->outcomes->isNotEmpty()) {
    //                 $course->syllabusEn->outcomes()->createMany($previousCourse->syllabusEn->outcomes->toArray());
    //             } else {
    //                 $course->syllabusEn->outcomes()->create([
    //                     'syllabus_id' => $course->syllabusEn->id,
    //                     'text' => null,
    //                     'order' => 1
    //                 ]);
    //             }
    //         } else {
    //             $outlinesEn = self::createEmptySyllabusOutlines($course, 'en');
    //             $course->syllabusEn->outlines()->createMany($outlinesEn);
    //             $course->syllabusEn->outcomes()->create([
    //                 'syllabus_id' => $course->syllabusEn->id,
    //                 'text' => null,
    //                 'order' => 1
    //             ]);
    //         }
    //     }
    // }

    public function createCourseSyllabus(Course $course, $personnelId)
    {
        $syllabusAlb = [
            'semester_id' => app('currentSemester')->id,
            'course_id' => $course->id,
            'course_desc' => null,
            'course_objective' => null,
            'lang_id' => 1, // Albanian
            'is_locked' => false,
            'basic_concepts' => null,
            'lecturer_notes' => null
        ];

        $syllabusEn = [
            'semester_id' => app('currentSemester')->id,
            'course_id' => $course->id,
            'course_desc' => null,
            'course_objective' => null,
            'lang_id' => 2, // English
            'is_locked' => false,
            'basic_concepts' => null,
            'lecturer_notes' => null
        ];

        $lecturer = Personnel::findOrFail($personnelId);

        // Get the previous course from the same lecturer
        $previousCourse = $lecturer->allCourses()
            ->where('version_id', $course->version_id)
            ->whereNot('semester_id', app('currentSemester')->id)
            ->orderByDesc('id')
            ->first();

        // If lecturer has this course for the first time, then copy from last course with this version id.
        if (is_null($previousCourse)) {
            $previousCourse = Course::query()
                ->where('version_id', $course->version_id)
                ->whereNot('semester_id', app('currentSemester')->id)
                ->orderByDesc('id')
                ->first();
        }

        // If previous course does not exist, create a new syllabus and empty fields
        if (is_null($previousCourse)) {
            // Check if there's no syllabus for this course in the current semester
            if ($course->syllabuses()->where('semester_id', app('currentSemester')->id)->doesntExist()) {
                $course->syllabuses()->createMany([$syllabusAlb, $syllabusEn]);

                $course->textbooks()->create([
                    'course_id' => $course->id,
                    'semester_id' => app('currentSemester')->id,
                    'textbook' => null,
                    'order' => 1
                ]);

                $course->references()->create([
                    'course_id' => $course->id,
                    'semester_id' => app('currentSemester')->id,
                    'reference' => null,
                    'order' => 1
                ]);

                $outlinesAlb = self::createEmptySyllabusOutlines($course, 'alb');
                $course->syllabusAlb->outlines()->createMany($outlinesAlb);

                $outlinesEn = self::createEmptySyllabusOutlines($course, 'en');
                $course->syllabusEn->outlines()->createMany($outlinesEn);

                $course->syllabusAlb->outcomes()->create([
                    'syllabus_id' => $course->syllabusAlb->id,
                    'text' => null,
                    'order' => 1
                ]);
                $course->syllabusEn->outcomes()->create([
                    'syllabus_id' => $course->syllabusEn->id,
                    'text' => null,
                    'order' => 1
                ]);
            }
        } else {
            // Fill in the data for Albanian syllabus
            $syllabusAlb['course_desc'] = $previousCourse->syllabusAlb?->course_desc;
            $syllabusAlb['course_objective'] = $previousCourse->syllabusAlb?->course_objective;
            $syllabusAlb['basic_concepts'] = $previousCourse->syllabusAlb?->basic_concepts;
            $syllabusAlb['lecturer_notes'] = $previousCourse->syllabusAlb?->lecturer_notes;

            // Fill in the data for English syllabus
            $syllabusEn['course_desc'] = $previousCourse->syllabusEn?->course_desc;
            $syllabusEn['course_objective'] = $previousCourse->syllabusEn?->course_objective;
            $syllabusEn['basic_concepts'] = $previousCourse->syllabusEn?->basic_concepts;
            $syllabusEn['lecturer_notes'] = $previousCourse->syllabusEn?->lecturer_notes;

            // Create Albanian and English syllabus only if they don't already exist
            if ($course->syllabuses()->where('semester_id', app('currentSemester')->id)->doesntExist()) {
                $course->syllabuses()->createMany([$syllabusAlb, $syllabusEn]);
            }

            // Handle textbooks
            if ($previousCourse->textbooks->isNotEmpty()) {
                $textbooks = $previousCourse->textbooks;
                foreach ($textbooks as $textbook) {
                    $textbook->semester_id = app('currentSemester')->id;
                }
                if ($course->textbooks()->where('semester_id', app('currentSemester')->id)->doesntExist()) {
                    $course->textbooks()->createMany($textbooks->toArray());
                }
            } else {
                $course->textbooks()->create([
                    'course_id' => $course->id,
                    'semester_id' => app('currentSemester')->id,
                    'textbook' => null,
                    'order' => 1
                ]);
            }

            // Handle references
            if ($previousCourse->references->isNotEmpty()) {
                $references = $previousCourse->references;
                foreach ($references as $reference) {
                    $reference->semester_id = app('currentSemester')->id;
                }
                if ($course->references()->where('semester_id', app('currentSemester')->id)->doesntExist()) {
                    $course->references()->createMany($references->toArray());
                }
            } else {
                $course->references()->create([
                    'course_id' => $course->id,
                    'semester_id' => app('currentSemester')->id,
                    'reference' => null,
                    'order' => 1,
                ]);
            }

            // Create outlines and outcomes for Albanian syllabus
            if ($previousCourse->syllabusAlb) {
                if ($previousCourse->syllabusAlb->outlines->isNotEmpty()) {
                    $outlinesAlb = $previousCourse->syllabusAlb->outlines;
                    foreach ($outlinesAlb as $outline) {
                        $outline->syllabus_id = $course->syllabusAlb->id;
                    }
                    if ($course->syllabusAlb->outlines()->where('syllabus_id', $course->syllabusAlb->id)->doesntExist()) {
                        $course->syllabusAlb->outlines()->createMany($outlinesAlb->toArray());
                    }
                } else {
                    $outlinesAlb = self::createEmptySyllabusOutlines($course, 'alb');
                    $course->syllabusAlb->outlines()->createMany($outlinesAlb);
                }

                if ($previousCourse->syllabusAlb->outcomes->isNotEmpty()) {
                    $outcomesAlb = $previousCourse->syllabusAlb->outcomes;
                    foreach ($outcomesAlb as $outcome) {
                        $outcome->syllabus_id = $course->syllabusAlb->id;
                    }
                    if ($course->syllabusAlb->outcomes()->where('syllabus_id', $course->syllabusAlb->id)->doesntExist()) {
                        $course->syllabusAlb->outcomes()->createMany($outcomesAlb->toArray());
                    }
                } else {
                    $course->syllabusAlb->outcomes()->create([
                        'syllabus_id' => $course->syllabusAlb->id,
                        'text' => null,
                        'order' => 1
                    ]);
                }
            }

            // Create outlines and outcomes for English syllabus
            if ($previousCourse->syllabusEn) {
                if ($previousCourse->syllabusEn->outlines->isNotEmpty()) {
                    $outlinesEn = $previousCourse->syllabusEn->outlines;
                    foreach ($outlinesEn as $outline) {
                        $outline->syllabus_id = $course->syllabusEn->id;
                    }
                    if ($course->syllabusEn->outlines()->where('syllabus_id', $course->syllabusEn->id)->doesntExist()) {
                        $course->syllabusEn->outlines()->createMany($outlinesEn->toArray());
                    }
                } else {
                    $outlinesEn = self::createEmptySyllabusOutlines($course, 'en');
                    $course->syllabusEn->outlines()->createMany($outlinesEn);
                }

                if ($previousCourse->syllabusEn->outcomes->isNotEmpty()) {
                    $outcomesEn = $previousCourse->syllabusEn->outcomes;
                    foreach ($outcomesEn as $outcome) {
                        $outcome->syllabus_id = $course->syllabusEn->id;
                    }
                    if ($course->syllabusEn->outcomes()->where('syllabus_id', $course->syllabusEn->id)->doesntExist()) {
                        $course->syllabusEn->outcomes()->createMany($outcomesEn->toArray());
                    }
                } else {
                    $course->syllabusEn->outcomes()->create([
                        'syllabus_id' => $course->syllabusEn->id,
                        'text' => null,
                        'order' => 1
                    ]);
                }
            }
        }
    }


    public static function createEmptySyllabusOutlines($course, $lang)
    {
        $outlines = [];
        $semesterWeeks = config('app.semester_weeks_number');

        if ($lang == 'alb') {
            for ($i = 1; $i < $semesterWeeks; $i++) {
                $outlines[] = [
                    'syllabus_id' => $course->syllabusAlb->id,
                    'order' => $i,
                ];
            }

            $outlines[] = [
                'syllabus_id' => $course->syllabusAlb->id,
                'text' => 'Provimi Final',
                'order' => $semesterWeeks
            ];
        } else {
            for ($i = 1; $i < $semesterWeeks; $i++) {
                $outlines[] = [
                    'syllabus_id' => $course->syllabusEn->id,
                    'order' => $i,
                ];
            }

            $outlines[] = [
                'syllabus_id' => $course->syllabusEn->id,
                'text' => 'Final Exam',
                'order' => $semesterWeeks
            ];
        }

        return $outlines;
    }
}
