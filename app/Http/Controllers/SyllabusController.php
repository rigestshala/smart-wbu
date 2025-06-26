<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Services\SyllabusService;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use App\Http\Requests\SyllabusPostRequest;

class SyllabusController extends Controller
{
    public function show(Course $course)
    {
        $this->authorize('ownsCourse', $course);
        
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

        return view('courses.syllabus.show', compact('course', 'outcomesAlb', 'outcomesEn'));
    }

    public function store(Request $request, Course $course)
    {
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

        $outcomesAlb = $request->input('outcomesAlb');
        $otherOutcomeAlbFields = ["syllabus_id" => $course->syllabusAlb ? $course->syllabusAlb->id : null];
        $outcomesAlbData = [];

        if ($outcomesAlb) {
            foreach ($outcomesAlb as $key => $outcome) {
                $outcomesAlbData[] = array_merge($outcome, $otherOutcomeAlbFields);
            }
        }

        $outcomesEn = $request->input('outcomesEn');
        $otherOutcomeEnFields = ["syllabus_id" => $course->syllabusEn ? $course->syllabusEn->id : null];
        $outcomesEnData = [];

        if ($outcomesEn) {
            foreach ($outcomesEn as $key => $outcome) {
                $outcomesEnData[] = array_merge($outcome, $otherOutcomeEnFields);
            }
        }

        $outlinesAlb = $request->input('outlinesAlb');
        foreach ($outlinesAlb as $outlineAlb) {
            $outline = $course->syllabusAlb?->outlines->where('id', $outlineAlb['id'])->first();
            if ($outline) {
                $outline->update([
                    'text' => $outlineAlb['text']
                ]);
            }
        }

        $outlinesEn = $request->input('outlinesEn');
        foreach ($outlinesEn as $outlineEn) {
            $outline = $course->syllabusEn?->outlines->where('id', $outlineEn['id'])->first();
            if ($outline) {
                $outline->update([
                    'text' => $outlineEn['text']
                ]);
            }
        }

        //update or create syllabus Albanian data
        $courseDescAlb = $request->input('courseDescAlb');
        $courseObjectivesAlb = $request->input('courseObjectivesAlb');
        $coreConceptsAlb = $request->input('coreConceptsAlb');
        $lecturerNotesAlb = $request->input('additionalNotesAlb');
        $otherSyllabusAlbFields = [
            'id' =>  $course->syllabusAlb ? $course->syllabusAlb->id : null,
            "semester_id" => $course->semester_id,
            "course_id" => $course->id,
            "lang_id" => 1,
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
            'id' => $course->syllabusEn ? $course->syllabusEn->id : null,
            "semester_id" => $course->semester_id,
            "course_id" => $course->id,
            "lang_id" => 2,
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

        $this->updateRelationship($course, $textbookData, 'textbooks');
        $this->updateRelationship($course, $referenceData, 'references');
        $this->updateRelationship($course->syllabusAlb, $outcomesAlbData, 'outcomes');
        $this->updateRelationship($course->syllabusEn, $outcomesEnData, 'outcomes');
        // $this->updateRelationship($course->syllabusAlb, $outlinesAlbData, 'outlines');
        // $this->updateRelationship($course->syllabusEn, $outlinesEnData, 'outlines');

        $title = __('status.success_title');

        $previousUrl = url()->previous();

        if (\Str::contains($previousUrl, 'course-syllabus-recover')) {
            // return redirect()->route('course_syllabus_recover.course.edit', compact('course', 'outcomesAlb', 'outcomesEn'));
            return redirect()->route('course_syllabus_recover.course.edit', $course->id)->with('status', ['type' => 'success', 'title' => $title]);
        }

        return redirect()->route('course.syllabus.show', $course->id)->with('status', ['type' => 'success', 'title' => $title]);
    }

    public function finalize(SyllabusPostRequest $request, Course $course)
    {
        $this->store($request, $course);

        // lock the syllabus
        $course->syllabuses()->update(['is_locked' => true]);

        $title = __('status.success_title');

        return redirect()->route('course.syllabus.show', $course->id)->with('status', ['type' => 'success', 'title' => $title]);
    }


    private function updateRelationship($model, $data, string $relationshipName)
    {
        $relationshipData = $data ?? [];

        $itemsInDb = $model->{$relationshipName}()->pluck('id');
        $itemsToUpdate = collect($relationshipData)->pluck('id');
        $itemsToDelete = $itemsInDb->diff($itemsToUpdate);

        $model->{$relationshipName}()->whereIn('id', $itemsToDelete)->delete();

        foreach ($relationshipData as $rel) {
            $model->{$relationshipName}()->updateOrCreate(Arr::only($rel, 'id'), $rel);
        }
    }
}
