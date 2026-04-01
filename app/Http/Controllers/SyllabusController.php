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
        if ($course->syllabusAlb?->outlines->isEmpty()) {
            $outlines = SyllabusService::createEmptySyllabusOutlines($course, 'alb');
            $course->syllabusAlb->outlines()->createMany($outlines);
        } 
        if ($course->syllabusEn?->outlines->isEmpty()) {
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

        $outcomesAlb = $request->input('outcomesAlb') ?? [];
        $otherOutcomeAlbFields = ["syllabus_id" => $course->syllabusAlb ? $course->syllabusAlb->id : null];
        $outcomesAlbData = [];

        if ($outcomesAlb) {
            foreach ($outcomesAlb as $key => $outcome) {
                $outcomesAlbData[] = array_merge($outcome, $otherOutcomeAlbFields);
            }
        }

        $outcomesEn = $request->input('outcomesEn') ?? [];
        $otherOutcomeEnFields = ["syllabus_id" => $course->syllabusEn ? $course->syllabusEn->id : null];
        $outcomesEnData = [];

        if ($outcomesEn) {
            foreach ($outcomesEn as $key => $outcome) {
                $outcomesEnData[] = array_merge($outcome, $otherOutcomeEnFields);
            }
        }

        $outlinesAlb = $request->input('outlinesAlb') ?? [];
        foreach ($outlinesAlb as $outlineAlb) {
            $outline = $course->syllabusAlb?->outlines->where('id', $outlineAlb['id'])->first();
            if ($outline) {
                $outline->update([
                    'text' => $outlineAlb['text']
                ]);
            }
        }

        $outlinesEn = $request->input('outlinesEn') ?? [];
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
            'id' =>  $course->syllabusAlb ? $course->syllabusAlb->id : \Str::uuid(),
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

        $syllabusAlb = $course->syllabusAlb()->updateOrCreate(Arr::only($syllabusAlbData[0], 'id'), $syllabusAlbData[0]);


        //update or create syllabus English data
        $courseDescEn = $request->input('courseDescEn');
        $courseObjectivesEn = $request->input('courseObjectivesEn');
        $coreConceptsEn = $request->input('coreConceptsEn');
        $lecturerNotesEn = $request->input('additionalNotesEn');
        $otherSyllabusEnFields = [
            'id' => $course->syllabusEn ? $course->syllabusEn->id : \Str::uuid(),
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

        $syllabusEn = $course->syllabusEn()->updateOrCreate(Arr::only($syllabusEnData[0], 'id'), $syllabusEnData[0]);
        
        $course->refresh();
        
        $syllabusAlb = $course->syllabusAlb()->first();
        $syllabusEn = $course->syllabusEn()->first();

        foreach($outcomesAlbData as $key => $outcomeAlb)
        {
            $outcomesAlbData[$key]['syllabus_id'] = $syllabusAlb->id;
        }
        foreach($outcomesEnData as $key => $outcomeEn)
        {
            $outcomesEnData[$key]['syllabus_id'] = $syllabusEn->id;
        }

        $this->updateRelationship($course, $textbookData, 'textbooks');
        $this->updateRelationship($course, $referenceData, 'references');
        $this->updateRelationship($syllabusAlb, $outcomesAlbData, 'outcomes');
        $this->updateRelationship($syllabusEn, $outcomesEnData, 'outcomes');
        // $this->updateRelationship($course->syllabusAlb, $outlinesAlbData, 'outlines');
        // $this->updateRelationship($course->syllabusEn, $outlinesEnData, 'outlines');

        $title = __('status.success_title');

        $previousUrl = url()->previous();

        if (\Str::contains($previousUrl, 'course-syllabus-recover')) {
            // return redirect()->route('course_syllabus_recover.course.edit', compact('course', 'outcomesAlb', 'outcomesEn'));
            return redirect()->route('course_syllabus_recover.course.edit', $course->id)->with('status', ['type' => 'success', 'title' => $title]);
        }

        if($course->semester_id == 16) {
            $this->updateEvaluation($course);
        }

        return redirect()->back()->with('status', ['type' => 'success', 'title' => $title]);
    }

    public function finalize(SyllabusPostRequest $request, Course $course)
    {

        $this->checkEvaluation($request);

        $this->store($request, $course);

        // lock the syllabus
        $course->syllabuses()->update(['is_locked' => true, 'status' => 'waiting', 'updated_by' => auth()->user()->person?->id]);

        $title = __('status.success_title');

        return redirect()->back()->with('status', ['type' => 'success', 'title' => $title]);
    }


    public function approve(SyllabusPostRequest $request, Course $course)
    {
        $this->checkEvaluation($request);

        $this->store($request, $course);

        $course->syllabuses()->update(['status' => 'approved', 'updated_by' => auth()->user()->person?->id]);

        $title = __('status.approved_title');

        if($course->semester_id > 15) {
            $this->createComponents($course);
        }

        return redirect()->back()->with('status', ['type' => 'success', 'title' => $title]);
    }

    public function reject(SyllabusPostRequest $request, Course $course)
    {
        $this->checkEvaluation($request);

        $this->store($request, $course);

        $course->syllabuses()->update(['status' => 'rejected', 'updated_by' => auth()->user()->person?->id]);

        $title = __('status.rejected_title');

        return redirect()->back()->with('status', ['type' => 'success', 'title' => $title]);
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


    public function updateEvaluation(Course $course)
    {
        $request = request();
        // $sum = 0;
        // if ( !$course->version->is_thesis ) {

        $evaluationComponents = [
            'participation',
            'assignments',
            'assessment1',
            'assessment2',
            'assessment3',
            'assessment4',
            'assessment5',
            'assessment6',
            'seminars_grade',
            'project',
            'labs',
            'practical_assignment',
            'presentation',
            'quiz',
            'midterm',
            'final_exam',
            'other',
        ];

        $sum = 0;

        foreach ($evaluationComponents as $component) {
            $sum += $request->get($component . '_count') * $request->get($component . '_percent');
        }

        // if ($sum != 100) throw new \Exception('Total Evaluation Percent cannot be higher or equal to 100%!');
        $data = [
            'attendance_count' => $request->get('participation_count') ?? 0,
            'attendance_percent' => $request->get('participation_percent') ?? 0,
            'assignment_count' => $request->get('assignments_count') ?? 0,
            'assignment_percent' => $request->get('assignments_percent') ?? 0,
            'assessment1_count' => $request->get('assessment1_count') ?? 0,
            'assessment1_percent' => $request->get('assessment1_percent') ?? 0,
            'assessment2_count' => $request->get('assessment2_count') ?? 0,
            'assessment2_percent' => $request->get('assessment2_percent') ?? 0,
            'assessment3_count' => $request->get('assessment3_count') ?? 0,
            'assessment3_percent' => $request->get('assessment3_percent') ?? 0,
            'assessment4_count' => $request->get('assessment4_count') ?? 0,
            'assessment4_percent' => $request->get('assessment4_percent') ?? 0,
            'assessment5_count' => $request->get('assessment5_count') ?? 0,
            'assessment5_percent' => $request->get('assessment5_percent') ?? 0,
            'assessment6_count' => $request->get('assessment6_count') ?? 0,
            'assessment6_percent' => $request->get('assessment6_percent') ?? 0,

            'seminars_count' => $request->get('seminars_grade_count') ?? 0,
            'seminars_percent' => $request->get('seminars_grade_percent') ?? 0,
            'project_count' => $request->get('project_count') ?? 0,
            'project_percent' => $request->get('project_percent') ?? 0,
            'lab_count' => $request->get('labs_count') ?? 0,
            'lab_percent' => $request->get('labs_percent') ?? 0,
            'practical_assignment_count' => $request->get('practical_assignment_count') ?? 0,
            'practical_assignment_percent' => $request->get('practical_assignment_percent') ?? 0,
            'presentation_count' => $request->get('presentation_count') ?? 0,
            'presentation_percent' => $request->get('presentation_percent') ?? 0,
            'quiz_count' => $request->get('quiz_count') ?? 0,
            'quiz_percent' => $request->get('quiz_percent') ?? 0,
            'midterm_count' => $request->get('midterm_count') ?? 0,
            'midterm_percent' => $request->get('midterm_percent') ?? 0,
            'final_count' => $request->get('final_exam_count') ?? 0,
            'final_percent' => $request->get('final_exam_percent') ?? 0,
            'other_count' => $request->get('other_count') ?? 0,
            'other_percent' => $request->get('other_percent') ?? 0,
        ];

        // $data = $request->input();
        $course->update($data);
        return redirect()->route('course.syllabus.show', $course->id)
            ->with('status', ['type' => 'success', 'title' => 'successfull action!']);
    }

    private function checkEvaluation($request) {
        $evaluationComponents = [
            'participation',
            'assignments',
            'assessment1',
            'assessment2',
            'assessment3',
            'assessment4',
            'assessment5',
            'assessment6',
            'seminars_grade',
            'project',
            'labs',
            'practical_assignment',
            'presentation',
            'quiz',
            'midterm',
            'final_exam',
            'other',
        ];

        $sum = 0;

        $arr = [];
        foreach ($evaluationComponents as $component) {
            // if($component === 'participation') $component = 'attendance';

            $sum += $request->get($component . '_count') * $request->get($component . '_percent');

            $arr[] = ['count' => $request->get($component . '_count'), 'percent' => $request->get($component . '_percent'), 'name' => $component];
        }

        if ($sum != 100) throw new \Exception('Total Evaluation Percent cannot be higher or equal to 100%!');

        return true;
    }

    public function createComponents(Course $course)
    {
        $examTypes = [
            // 'midterm' => 'midterm_count',
            // 'quiz' => 'quiz_count', 
            // 'project' => 'project_count', 
            // 'term_project' => 'term_project_count',
            // 'lab' => 'lab_count',
            // 'attendance' => 'attendance_count',
            // 'final' => 'final_count',

            'participation' => 'attendance_count',
            'assignment' => 'assignment_count',
            'assessment1' => 'assessment1_count',
            'assessment2' => 'assessment2_count',
            'assessment3' => 'assessment3_count',
            'assessment4' => 'assessment4_count',
            'assessment5' => 'assessment5_count',
            'assessment6' => 'assessment6_count',
            'seminars' => 'seminars_count',
            'project' => 'project_count',
            'lab' => 'lab_count',
            'practical_assignment' => 'practical_assignment_count',
            'presentation' => 'presentation_count',
            'quiz' => 'quiz_count',
            'midterm' => 'midterm_count',
            'final' => 'final_count',
            'other' => 'other_count',
        ];

        $exams = [];

        $currentSemester = app('latestSemester');
        foreach ($examTypes as $examName => $examCount) {
            if($course->{$examCount} > 0){
                for ($i = 0; $i < $course->{$examCount}; $i++) {

                    $name =  ucfirst($examName);
                    if($course->{$examCount} > 1) {
                        $name .= ' ' . ($i+1);
                    }

                    $componentName = $examName;
                    
                    if($examName === 'participation') $componentName = 'attendance';

                    $exams[] = [
                        'name' => $name,
                        'course_id' => $course->id,
                        'semester_id' => $currentSemester->id,
                        'type' => $examName,
                        'order' => $i+1,
                        'over_point' => 100,
                        'percent' => $course->{$componentName . '_percent'},
                    ];
                }
            }
        }

        $course->exams()->createMany($exams);

        return;
    }
}
