<?php

namespace App\Http\Controllers\Personnel\StudentAffairs\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Http\Requests\StudentPostRequest;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Http;
use App\Services\PhotoSaverService;
use Illuminate\Support\Facades\File;

class Update extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function __invoke(StudentPostRequest $request, $id)
    {   
        $student = Student::findOrFail($id);

        $studentData = $request->input();

        if ($request->hasFile('photo')) {
            $photo = $request->file('photo');

            $photoSaverService = new PhotoSaverService();

            // Validate that the uploaded file is an image
            $request->validate([
                'photo' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            ]);

            // If a previous photo exists, delete it
            if ($student->photo) {
                $dimensions = ['orig', 'big', 'mid', 'detail', 'thumb'];

                foreach ($dimensions as $dimension) {
                    // Construct the path for the photo in each dimension folder
                    $oldPhotoPath = public_path("content/photos/students/{$dimension}/{$student->photo}");
            
                    // Check if the file exists and then delete it
                    if (file_exists($oldPhotoPath)) {
                        File::delete($oldPhotoPath);
                    }
                }
            }

            // Use the PhotoSaverService to save the new photo
            $photoSaverService
                ->setAccountType('students')
                ->setPhoto($photo)
                ->save();

            // Update the student record with the new photo name
            $studentData['photo'] = $photoSaverService->getPhotoName() . '.jpg';
        }

        $student->update($studentData);

        if ($student->studyProgram->type === 'bachelor') {
            $this->updateDocuments($student, $request, 'bachelor');
        } else if ($student->studyProgram->type === 'master') {
            $this->updateDocuments($student, $request, 'master');
        }

        $this->updateStudentHighSchool($request, $student);
        
        $this->updateStudentUniversity($request, $student);
        
        $languageData = $request->input('language');
        
        $this->updateRelationship($student, $languageData, 'languageInfo');
        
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

    private function updateStudentHighSchool(StudentPostRequest $request, Student $student)
    {
        // $studentData    = $request->except(['high_school', 'university']);
        $highSchoolData = $request->input('high_school');
        $highSchoolData['education_type'] = 'high school';

        // $student->update($studentData);
	if(isset($highSchoolData['school_name'])){
		$student->highSchool->update($highSchoolData);
	}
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
