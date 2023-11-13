<?php

namespace App\Http\Controllers\Personnel\StudentAffairs\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Http\Requests\StudentPostRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;

class Update extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(StudentPostRequest $request,  $id)
    {
        // $validatedData = $request->validated($id);

        $request->validate([
            'photo' => 'nullable|image|mimes:png,jpg|max:2048',
        ]);
        
        $student = Student::findOrFail($id);

        $this->updateStudentDetails($request, $student);

        // $this->updateStudentPhoto($request, $photoSaverService, $student);

        if ($student->studyProgram->type === 'bachelor') {
            $this->updateDocuments($student, $request, 'bachelor');
        } else if ($student->studyProgram->type === 'master') {
            $this->updateDocuments($student, $request, 'master');
        }

        $this->updateStudentHighSchool($request, $student);

        $this->updateStudentUniversity($request, $student);

        $languageData = $request->input('language');

        $this->updateRelationship($student, $languageData, 'languageInfo');

        if ($request->hasFile('photo')) {

            $photo = $request->file('photo');
            $photoFileName = $photo->getClientOriginalName();

            $photoFile = file_get_contents($photo->path());

            // Attach the file to the request
            $response = Http::attach('photo', $photoFile, $photoFileName)
                ->post('https://bis.beder.edu.al/api?action=upload_photo');

    
            if ($response->successful()) {
                $responseData = $response->json();
                $photoName = $responseData['data']['photo'];

                // Update student photo
                $student->update(['photo' => $photoName]);
            }
        }
        
        return redirect()->route('student.edit', $id)->with('status', ['type' => 'success', 'title' => 'Updated successfully!']);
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

    private function updateStudentDetails(StudentPostRequest $request, Student $student)
    {
        $studentData = $request->input();

        $student->update($studentData);
    }

    // private function updateStudentPhoto(StudentPostRequest $request, PhotoSaverService $photoSaverService, Student $student)
    // {
    //     $photo = $request->file('photo');
        
    //     if (!is_null($photo)) {
    //         $photoSaverService
    //             ->setAccountType('student')
    //             ->setPhoto($photo)
    //             ->save();

    //         $student->update(['photo' => $photoSaverService->getPhotoName()]);
    //     }
    // }

    private function updateStudentHighSchool(StudentPostRequest $request, Student $student)
    {
        $studentData    = $request->except(['high_school', 'university']);
        $highSchoolData = $request->input('high_school');
        $highSchoolData['education_type'] = 'high school';

        $student->update($studentData);
        $student->highSchool->update($highSchoolData);
    }

    private function updateStudentUniversity(StudentPostRequest $request, Student $student)
    {
        $universityData = $request->input('university');
        
        if ($student->previousUniversity) {
            $student->previousUniversity->update($universityData);
        } elseif( isset($universityData['school_name']) ){
            // TODO: IMPLEMENT MASTER AS WELL
            $universityData['education_type'] = 'bachelor';

            $student->previousUniversity()->create($universityData);
        }
    }

    private function updateDocuments(Student $student, $request, $program_type) {
        $documentTypes = \DB::table('student_document_types')->select('id', 'name')->where('program_type', $program_type)->get();
    
        foreach ($documentTypes as $key => $documentType) {
            $student->documents()->where('document_type_id', $documentType->id)->update(['is_required' => false, 'is_available' => false]);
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
    
        $doc_validity_dates = $request->input('valid_until');
        if ($doc_validity_dates) {
            foreach ($doc_validity_dates as $docId => $date) {
                $student->documents()->where('document_type_id', $docId)->update(['valid_until' => $date]);
            }
        }
    }
}
