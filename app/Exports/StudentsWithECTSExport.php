<?php

namespace App\Exports;

use App\Models\AcademicYear;
use App\Models\Student;
use App\Models\Semester;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Services\Beder\TranscriptManager;

class StudentsWithECTSExport implements FromCollection, WithHeadings, WithMapping
{
    protected $academicYear;
    protected $semesters;

    public function __construct($academicYear)
    {
        $this->academicYear = AcademicYear::findOrFail(13);
        $this->semesters = Semester::where('year_id', 13)->get();
    }

    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        ini_set('memory_limit', '512M');
        
        $academicYear = $this->academicYear;
        $semesters = $this->semesters;
        $programType = 'bachelor';
        
        // Fetch students that belong to the program type and have grades in the selected semesters
        return Student::whereHas('studyProgram', function($query) use ($programType) {
            $query->where('type', $programType);
        })
        ->whereHas('finalGrades', function($query) use ($semesters) {
            $query->whereIn('exam_session_id', $semesters->pluck('id'));
        })
        ->with(['studyProgram', 'transfer', 'termination', 'graduation'])
        ->get()
        ->map(function ($student) use ($semesters, $academicYear) {

            // Get transcript data for the student
            $transcript = (new TranscriptManager)->getTranscript($student, 'detailed');
            $transcriptData = $transcript->getTranscriptData();
            if ($transcript !== null) {
                $totals = $transcript->getTranscriptTotals();
                // dd($transcript->getTranscriptData());
                $averageCGPAFormatted = number_format($totals['overall_overfour_average'] ?? 0, 2);
                $ectsCompleted = $totals['overall_ects_comp'] ?? 0;
            } else {
                $averageCGPAFormatted = null;
                $ectsCompleted = null;
            }

            $semesterIds = $semesters->pluck('id')->toArray();
            $semesterRows = $semesters->map(function($semester) use ($semesterIds, $transcriptData) {
                // Check if the semester exists in the transcript data
                $semesterTranscript = isset($transcriptData[$semester->id]) ? $transcriptData[$semester->id] : null;
    
                // If the transcript for that semester exists, get the cumulative completed ECTS
                $ectsCompletedForSemester = $semesterTranscript ? 
                    ($semesterTranscript['totals']['cummulative']['completed_ects'] ?? '-') : '-';
                
                return [
                    'semester_name' => $semester->name . ' / ' . $this->academicYear->name,
                    'ects_completed' => $ectsCompletedForSemester, // Use correct ECTS from the transcript
                ];
            });

            return [
                'id_number' => $student->number,
                'faculty_name' => $student->studyProgram->department->faculty->name,
                'program_name' => $student->studyProgram->name,
                'year_of_study' => $student->current_class,
                'matriculation_no' => $student->matriculation_number,
                'name' => $student->first_name,
                'father_name' => $student->father_name,
                'surname' => $student->last_name,
                'email' => $student->email,
                'birthdate' => $student->birthdate ? $student->birthdate->format('d/m/Y') : 'N/A',
                'gender' => $student->gender,
                'maritial_status' => $student->marital_status ?? 'N/A',
                'birth_place_district' => $student->birthPlaceDistrict,
                'birth_place_municipality' => $student->birthPlaceMunicipality,
                'birth_place_city' => $student->birthPlaceCity,
                'birth_place_country' => $student->birthPlaceCountry,
                'citizenship' => $student->citizenship ?? 'N/A',
                'id_document_type' => $student->idDocumentType ?? 'N/A',
                'id_document_no' => $student->id_document_no ?? 'N/A',
                'registration_date' => $student->created_at->format('d/m/Y'),
                'transfer_type' => $student->transfer_type ?? 'N/A',
                'transfer_old_matriculation_no' => $student->transfer_old_matriculation_no ?? 'N/A',
                'transfer_university' => $student->transfer_university ?? 'N/A',
                'status' => $student->status ?? 'N/A',
                'termination_reason' => $student->termination_reason ?? 'N/A',
                'termination_date' => $student->termination_date ?? 'N/A',
                'graduation_thesis_date' => $student->graduation_thesis_date ?? 'N/A',
                'graduation_graduation_date' => $student->graduation_graduation_date ?? 'N/A',
                'graduation_decision_date' => $student->graduation_decision_date ?? 'N/A',
                'graduation_decision_no' => $student->graduation_decision_no ?? 'N/A',
                'graduation_diploma_no' => $student->graduation_diploma_no ?? 'N/A',
                'graduation_diploma_date' => $student->graduation_diploma_date ?? 'N/A',
                'diploma_withdrawal' => $student->diploma_withdrawal ?? 'N/A',
                'semesters' => $semesterRows, // ECTS for each semester
                'ects_completed' => $ectsCompleted ?? 'N/A',
                'average' => $averageCGPAFormatted ?? 'N/A',
            ];
        });
    }

    public function headings(): array
    {
        // Prepare headers for the Excel file
        $headers = [
            'Nr',
            'Student ID Number',
            'Faculty Name',
            'Program Name',
            'Current Year of Study',
            'Matriculation No',
            'Student Name',
            'Father Name',
            'Student Surname',
            'Email',
            'Birthdate',
            'Gender',
            'Marital Status',
            'Birth Place District',
            'Birth Place Municipality',
            'Birth Place City',
            'Birth Place Country',
            'Citizenship',
            'ID Document Type',
            'ID Document No',
            'Registration Date',
            'Transfer Type',
            'Transfer Old Matriculation No',
            'Transfer University',
            'Status',
            'Termination Reason',
            'Termination Date',
            'Graduation - Thesis Date',
            'Graduation - Graduation Date',
            'Graduation - Decision Date',
            'Graduation - Decision No',
            'Graduation - Diploma No',
            'Graduation - Diploma Date',
            // 'Diploma Withdrawal',
        ];

        // Add semester-specific ECTS columns dynamically
        foreach ($this->semesters as $semester) {
            $headers[] = "ECTS Comp. ({$semester->name} / {$this->academicYear->name})";
        }

        // Add overall ECTS completed and CGPA
        $headers[] = 'ECTS Completed Overall';
        $headers[] = 'CGPA';

        return $headers;
    }


    /**
     * Map the data for each student for each column.
     */
    public function map($student): array
    {
        // Static data for the student
        $data = [
            $student['id_number'],
            $student['faculty_name'],
            $student['program_name'],
            $student['year_of_study'],
            $student['matriculation_no'],
            $student['name'],
            $student['father_name'],
            $student['surname'],
            $student['email'],
            $student['birthdate'],
            $student['gender'],
            $student['maritial_status'],
            $student['birth_place_district'],
            $student['birth_place_municipality'],
            $student['birth_place_city'],
            $student['birth_place_country'],
            $student['citizenship'],
            $student['id_document_type'],
            $student['id_document_no'],
            $student['registration_date'],
            $student['transfer_type'],
            $student['transfer_old_matriculation_no'],
            $student['transfer_university'],
            $student['status'],
            $student['termination_reason'],
            $student['termination_date'],
            $student['graduation_thesis_date'],
            $student['graduation_graduation_date'],
            $student['graduation_decision_date'],
            $student['graduation_decision_no'],
            $student['graduation_diploma_no'],
            $student['graduation_diploma_date'],
            $student['diploma_withdrawal'],  // Ensure this is mapped correctly
        ];

        // Add semester-specific ECTS data
        foreach ($student['semesters'] as $semesterRow) {
            $data[] = $semesterRow['ects_completed'];  // Add the ECTS completed for each semester
        }

        // Add overall ECTS completed and CGPA at the end
        $data[] = $student['ects_completed'];  // Overall ECTS completed
        $data[] = $student['average'];  // CGPA

        return $data;
    }
}
