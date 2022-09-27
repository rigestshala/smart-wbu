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
        foreach ($outlinesAlbData as $key => $outline) {
            $course->syllabusAlb->outlines()->updateOrCreate($outline);
        }


        $this->updateCourseRelationship($course, $textbookData, 'textbooks');

        $this->updateCourseRelationship($course, $referenceData, 'references');

        $this->updateSyllabusRelationship($course->syllabusAlb, $outcomeAlbData, 'outcomes');

        $this->updateSyllabusRelationship($course->syllabusEn, $outcomeEnData, 'outcomes');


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
