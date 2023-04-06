<?php

namespace App\Http\Controllers\Personnel\StudentAffairs\Student;

use App\Http\Controllers\Controller;
use App\Services\PhotoSaverService;
use App\Models\Student;
use App\Http\Requests\StudentPostRequest;
use App\Models\StudentPreviousEducation;
use Illuminate\Support\Arr;

class Update extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(StudentPostRequest $request, PhotoSaverService $photoSaverService, $id)
    {
        $validated = $request->validated($id);

        $student = Student::findOrFail($id);

        $studentData = $request->input();
        $photo = $request->file('photo');

        if (!is_null($photo)) {
            $photoSaverService
                ->setAccountType('student')
                ->setPhoto($photo)
                ->save();

            $studentData['photo'] = $photoSaverService->getPhotoName();
        }

        $student->update($studentData);


        $documentTypes = \DB::table('student_document_types')->select('id', 'name')->whereNull('match_code')->get();
        foreach ($documentTypes as $key => $documentType) {
            $student->documents()->where('document_type_id', $documentType->id)->update(['is_required' => false]);
        }

        foreach ($documentTypes as $key => $documentType) {
            $student->documents()->where('document_type_id', $documentType->id)->update(['is_available' => false]);
        }

        $required_docs = $request->input('is_required');
        if ($required_docs) {
            foreach ($required_docs as $key => $value) {
                $student->documents()->where('document_type_id', $key)->update(['is_required' => true]);
            }
        }

        $available_docs = $request->input('is_available');
        if ($available_docs) {
            foreach ($available_docs as $key => $value) {
                $student->documents()->where('document_type_id', $key)->update(['is_available' => true]);
            }
        }

        $studentData    = $request->except(['high_school', 'university']);
        $highSchoolData = $request->input('high_school');
        $highSchoolData['education_type'] = 'high school';

        $universityData = $request->input('university');
        $languageData = $request->input('language');

        $student->update($studentData);
        $student->highSchool->update($highSchoolData);
        
        if ($student->previousUniversity) {
            $student->previousUniversity->update($universityData);
        } elseif( isset($universityData['school_name']) ){
            // TODO: IMPLEMENT MASTER AS WELL
            $universityData['education_type'] = 'bachelor';

            $student->previousUniversity()->create($universityData);
        }


        $this->updateRelationship($student, $languageData, 'languageInfo');

        return redirect()->route('student.show', $id)->with('status', ['type' => 'success', 'title' => 'Updated successfully!']);
    }

    private function updateRelationship(Student $student, $data, string $relationshipName)
    {
        $relationshipData = $data ?? [];

        $itemsInDb = $student->{$relationshipName}()->pluck('id');
        $itemsToUpdate = collect($relationshipData)->pluck('id');
        $itemsToDelete = $itemsInDb->diff($itemsToUpdate);

        $student->{$relationshipName}()->whereIn('id', $itemsToDelete)->delete();

        foreach ($relationshipData as $rel) {
            $student->{$relationshipName}()->updateOrCreate(Arr::only($rel, 'id'), $rel);
        }
    }
}
