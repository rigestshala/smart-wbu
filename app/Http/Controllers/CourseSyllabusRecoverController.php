<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\SyllabusService;
use App\Models\Semester;
use App\Models\Course;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Support\Arr;
use App\Models\Student;
use App\Models\StudyProgram;

class CourseSyllabusRecoverController extends Controller
{
    public function index()
    {
        $semesters = Semester::where('type', 'normal')->orderBy('id', 'desc')->get();
        return view('course_syllabus_recover.index', compact('semesters'));
    }


    public function students()
    {
        // if (Gate::denies('department_coordinator')) {
        //     abort(403);
        // }

        $query = request()->input('query');

        // Collect filters from request
        $filters = collect();
        if (request()->has('filters') && request()->input('filters') !== '') {
            $filters = Str::of(request()->input('filters'))
                ->explode('|')
                ->map(fn($v) => str_replace(':', '=', trim($v)))
                ->filter();
        }

        $sort = request()->get('sort');
        $sorts = collect($sort)->filter()->map(fn($v, $k) => "{$k}:{$v}")->values()->toArray();

        // Apply filters to MeiliSearch
        $students = Student::search($query, function (\MeiliSearch\Endpoints\Indexes $index, $query, $options) use ($filters, $sorts) {
            $options['filter'] = $filters;
            $options['sort'] = $sorts;
            return $index->rawSearch($query, $options);
        })->paginate(20);

        $students = $students->appends(request()->except('page'));

        // Convert filters into an associative array
        $filters_array = Arr::collapse(collect($filters)->map(fn($f) => Str::of($f)->explode('='))->toArray());
        $filters = [];
        for ($i = 0, $lim = count($filters_array); $i < $lim; $i += 2) {
            $filters[$filters_array[$i]] = $filters_array[$i + 1] ?? null;
        }

        // You can choose to load all programs or none if not needed
        $studyPrograms = StudyProgram::select('id', 'name', 'name_en', 'type')
            ->orderBy('type')
            ->get();

        if (request()->getMethod() == 'POST') {
            return view('course_syllabus_recover.students.student_list')->with(['students' => $students]);
        }

        return view('course_syllabus_recover.students.index', compact('students', 'query', 'filters', 'studyPrograms'));
    }



     public function studentCurriculum(StudyProgram $program, $startYear = null)
    {
        $programId = $program->id;
        $authPerson = Auth::user()->person;

        $semester_count = $program->curricula->semesters;
        $semesters = range(1, $semester_count);
        $semesters[] = 0;

        $startYears = $program->curriculums()->orderByDesc('start_year')->pluck('start_year');

        $programCurriculum = $program->curricula;

        if ($startYear) {
            if ( !in_array($startYear, $startYears->toArray()) ) {
                abort(403);
            }
            $programCurriculum = $program->curriculums()->where('start_year', $startYear)->first();
        }

        $semesterCourses = $programCurriculum->courses->sortBy('code')->groupBy('pivot.semester');

        $electives = \DB::table('curricula_definition_version_courses')
            ->where('curricula_definition_version_id', $programCurriculum->id)
            ->where('course_definition_version_id', null)
            ->get()
            ->groupBy('semester');

        return view('course_syllabus_recover.student_curriculum', compact('program', 'programId', 'semester_count', 'semesterCourses', 'electives', 'semesters', 'startYears', 'startYear'));
    }

    public function coursesByVersion($version)
    {
        $courses = Course::whereHas('students')->where('version_id', $version)->orderByDesc('semester_id')->get();

        return view('course_syllabus_recover.courses_by_version', compact('courses', 'version'));
    }


    public function showCourse($lang, StudyProgram $studyProgram, Course $course){

        $courseDefinitionVersion = $studyProgram->curricula->courses()->firstWhere('course_definition_version_id', $course->version_id);
        $semester = $courseDefinitionVersion?->pivot->semester;

        return view('curricula.course_details', compact('course', 'studyProgram', 'semester'));
    }

    public function showStudentCourses(Student $student)
    {
        $courses = $student->courses
            ->where('is_sealed', true)
            ->groupBy('code')
            ->map(fn($cList) => $cList->sortBy('semester_id')->first())
            ->sortBy('semester_id');

        return view('course_syllabus_recover.student_courses', compact('student', 'courses'));
    }


    public function edit(Course $course)
    {
        $outcomesAlb = $course->syllabusAlb?->outcomes;
        $outcomesEn = $course->syllabusEn?->outcomes;

        $outcomesAlbLength = $course->syllabusAlb?->outcomes->count();
        $outcomesEnLength = $course->syllabusEn?->outcomes->count();
    
        // Find the maximum length
        $maxLength = max($outcomesAlbLength, $outcomesEnLength);

        // Pad the shorter collection with a new array of empty values
        if ($outcomesAlbLength != $outcomesEnLength) {
            if ($outcomesAlbLength < $outcomesEnLength) {
                $emptyValues = [
                    'id' => null,
                    'syllabus_id' => null,
                    'text' => null,
                    'order' => null,
                ];
                $outcomesAlb->push($emptyValues);
                $outcomesAlb = $outcomesAlb->pad($maxLength, $outcomesAlb->last());
            } else {
                $emptyValues = [
                    'id' => null,
                    'syllabus_id' => null,
                    'text' => null,
                    'order' => null,
                ];
                $outcomesEn->push($emptyValues);
                $outcomesEn = $outcomesEn->pad($maxLength, $outcomesEn->last());
            }
        }

        // Ensure outlines are created for both Albanian and English syllabuses if they are empty
        if ($course->syllabusAlb->outlines->isEmpty()) {
            $outlines = SyllabusService::createEmptySyllabusOutlines($course, 'alb');
            $course->syllabusAlb->outlines()->createMany($outlines);
        } 
        if ($course->syllabusEn->outlines->isEmpty()) {
            $outlines = SyllabusService::createEmptySyllabusOutlines($course, 'en');
            $course->syllabusEn->outlines()->createMany($outlines);
        }

        return view('course_syllabus_recover.edit_course_syllabus', compact('course', 'outcomesAlb', 'outcomesEn'));
    }

    public function update(Request $request, Course $course)
    {
        $validated = $request->validate([
            'description' => 'nullable|string',
            'objectives' => 'nullable|string',
            'outcomes' => 'nullable|string',
            'outlines' => 'nullable|string',
        ]);

        $course->update($validated);

        return redirect()->route('course_syllabus_recover.semester', $course->semester_id)
                         ->with('success', 'Course syllabus updated successfully.');
    }
}
