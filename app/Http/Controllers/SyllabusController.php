<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Syllabus;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class SyllabusController extends Controller
{
    public function index()
    {

        $courses = Course::where('department_id', 7)->orderBy('id', 'DESC')->paginate(20);

        return view('courses.syllabus.index', compact('courses'));
    }

    public function show(Course $course)
    {
        return view('courses.syllabus.show')->with(['course' => $course]);
    }

    public function edit(Course $course)
    {
        $syllabus = Syllabus::where('course_id', $course->id)->get();

        return view('courses.syllabus.edit')->with(['course' => $course, 'syllabus' => $syllabus]);
    }

    public function store(Request $request, Course $course)
    {
        // dd($request->input());
        $textbooks = $request->input('textbooks');
        $otherTextbookFields = ["course_id" => $course->id, "semester_id" => $course->semester_id];
        $textbookData = [];

        if ($textbooks) {
            foreach ($textbooks as $key => $textbook) {
                $textbookData[] = array_merge($textbook, $otherTextbookFields);
            }
        }

        $references = $request->input('references');
        $otherReferenceFields = ["course_id" => $course->id, "semester_id" => $course->semester_id];
        $referenceData = [];

        if ($references) {
            foreach ($references as $key => $reference) {
                $referenceData[] = array_merge($reference, $otherReferenceFields);
            }
        }

        $outcomeAlb = $request->input('outcomeAlb');
        $otherOutcomeAlbFields = ["syllabus_id" => $course->syllabusAlb->id];
        $outcomeAlbData = [];

        if ($outcomeAlb) {
            foreach ($outcomeAlb as $key => $outcome) {
                $outcomeAlbData[] = array_merge($outcome, $otherOutcomeAlbFields);
            }
        }

        $outcomeEn = $request->input('outcomeEn');
        $otherOutcomeEnFields = ["syllabus_id" => $course->syllabusEn->id];
        $outcomeEnData = [];

        if ($outcomeEn) {
            foreach ($outcomeEn as $key => $outcome) {
                $outcomeEnData[] = array_merge($outcome, $otherOutcomeEnFields);
            }
        }


        $outlinesAlb = $request->input('outlinesAlb');
        $otherOutlinesAlbFields = ["syllabus_id" => $course->syllabusAlb->id];
        $outlinesAlbData = [];

        if ($outlinesAlb) {
            foreach ($outlinesAlb as $key => $outline) {
                $outlinesAlbData[] = array_merge($outline, $otherOutlinesAlbFields);
            }
        }

        $outlinesEn = $request->input('outlinesEn');
        $otherOutlinesEnFields = ["syllabus_id" => $course->syllabusEn->id];
        $outlinesEnData = [];

        if ($outlinesEn) {
            foreach ($outlinesEn as $key => $outline) {
                $outlinesEnData[] = array_merge($outline, $otherOutlinesEnFields);
            }
        }

        //update or create syllabus Albanian data
        $courseDescAlb = $request->input('courseDescAlb');
        $courseObjectivesAlb = $request->input('courseObjectivesAlb');
        $coreConceptsAlb = $request->input('coreConceptsAlb');
        $lecturerNotesAlb = $request->input('additionalNotesAlb');
        $otherSyllabusAlbFields = [
            'id' => $course->syllabusAlb->id ?? null,
            "semester_id" => $course->syllabusAlb->semester_id,
            "course_id" => $course->id,
            "section_order" => 1,
            "syllabus_lang_id" => 1,
            "is_locked" => false,
        ];

        $syllabusAlbData = [];
        $syllabusAlbData[] = array_merge(
            $otherSyllabusAlbFields,
            $courseDescAlb,
            $courseObjectivesAlb,
            $coreConceptsAlb,
            $lecturerNotesAlb,
        );

        $course->syllabusAlb()->updateOrCreate(Arr::only($syllabusAlbData[0], 'id'), $syllabusAlbData[0]);


        //update or create syllabus English data
        $courseDescEn = $request->input('courseDescEn');
        $courseObjectivesEn = $request->input('courseObjectivesEn');
        $coreConceptsEn = $request->input('coreConceptsEn');
        $lecturerNotesEn = $request->input('additionalNotesEn');
        $otherSyllabusEnFields = [
            'id' => $course->syllabusEn->id,
            "semester_id" => $course->syllabusEn->semester_id,
            "course_id" => $course->id,
            "section_order" => 1,
            "syllabus_lang_id" => 2,
            "is_locked" => false,
        ];

        $syllabusEnData = [];
        $syllabusEnData[] = array_merge(
            $otherSyllabusEnFields,
            $courseDescEn,
            $courseObjectivesEn,
            $coreConceptsEn,
            $lecturerNotesEn,
        );

        $course->syllabusEn()->updateOrCreate(Arr::only($syllabusEnData[0], 'id'), $syllabusEnData[0]);

        $this->updateCourseRelationship($course, $textbookData, 'textbooks');

        $this->updateCourseRelationship($course, $referenceData, 'references');

        $this->updateSyllabusRelationship($course->syllabusAlb, $outcomeAlbData, 'outcomes');

        $this->updateSyllabusRelationship($course->syllabusEn, $outcomeEnData, 'outcomes');

        $this->updateSyllabusRelationship($course->syllabusAlb, $outlinesAlbData, 'outlines');

        $this->updateSyllabusRelationship($course->syllabusEn, $outlinesEnData, 'outlines');


        return redirect()->route('syllabus.edit', $course->id)
            ->with('status', 'Syllabus updated successfully!');
    }


    private function updateCourseRelationship(Course $course, $data, string $relationshipName)
    {
        $relationshipData = $data ?? [];

        $itemsInDb = $course->{$relationshipName}()->pluck('id');
        $itemsToUpdate = collect($relationshipData)->pluck('id');
        $itemsToDelete = $itemsInDb->diff($itemsToUpdate);

        $course->{$relationshipName}()->whereIn('id', $itemsToDelete)->forceDelete();

        foreach ($relationshipData as $rel) {
            $course->{$relationshipName}()->updateOrCreate(Arr::only($rel, 'id'), $rel);
        }
    }

    private function updateSyllabusRelationship(Syllabus $syllabus, $data, string $relationshipName)
    {
        $relationshipData = $data ?? [];

        $itemsInDb = $syllabus->{$relationshipName}()->pluck('id');
        $itemsToUpdate = collect($relationshipData)->pluck('id');
        $itemsToDelete = $itemsInDb->diff($itemsToUpdate);

        $syllabus->{$relationshipName}()->whereIn('id', $itemsToDelete)->forceDelete();

        foreach ($relationshipData as $rel) {
            $syllabus->{$relationshipName}()->updateOrCreate(Arr::only($rel, 'id'), $rel);
        }
    }
}
