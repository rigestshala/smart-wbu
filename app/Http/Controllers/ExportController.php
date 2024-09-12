<?php

namespace App\Http\Controllers;

use App\Exports\StudentCardApplicationsExport;
use App\Exports\StudentRegistrationsExport;
use App\Jobs\ExportStudentsJob;
use App\Jobs\ExportFinanceReport;
use App\Models\Student;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Gate;

class ExportController extends Controller
{
    public function card_applications() 
    {
        if (Gate::denies('student_affairs')) {
            abort(403);
        }
        return Excel::download(new StudentCardApplicationsExport, 'card_applications.xlsx');
    }

    public function student_registrations() 
    {
        if (Gate::denies('student_affairs') && Gate::denies('finance')){
            abort(403);
        }
        $currentDate = now()->format('d_m_Y');
        $fileName = "student_registrations_{$currentDate}.xlsx";
        return Excel::download(new StudentRegistrationsExport, $fileName);
    }


    public function export_finance_report() 
    {
        if (Gate::denies('finance')) {
            abort(403);
        }
        ExportFinanceReport::dispatch();
        return view('finance.students.index')->with('status', ['type' => 'success', 'title' => 'Export started!']);
    }

    public function export_students($programType) 
    {
        if (Gate::denies('student_affairs')) {
            abort(403);
        }

        // ExportStudentsJob::dispatch($programType);

        $students = Student::whereHas('studyProgram', function($query) use ($programType) {
            $query->where('type', $programType);
        })
        ->with(['studyProgram', 'languageInfo.language', 'highSchool', 'previousUniversity', 'transfer', 'termination', 'graduation'])
        ->get()
        ->map(function ($student) {
            $languages = $student->languageInfo->map(function ($languageInfo) {
                $language = $languageInfo->language->name ?? 'N/A';
                $is_native = $languageInfo->is_native ? 'Yes' : 'No';
                $level = $languageInfo->level_albanian ?? 'N/A';
                $exam_type = $languageInfo->exam_type ?? 'N/A';
                $exam_date = $languageInfo->exam_date ? $languageInfo->exam_date->format('d.m.Y') : 'N/A';
                $score = $languageInfo->score ?? 'N/A';
    
                return "$language (Native: $is_native, Level: $level, Exam Type: $exam_type, Exam Date: $exam_date, Score: $score)";
            })->implode(', ');
    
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
                'birthdate' => $student->birthdate ? $student->birthdate->format('d.m.Y') : 'N/A',
                'gender' => $student->translated_gender,
                'maritial_status' => $student->translated_marital_status,
                'birth_place_district' => $student->birthplace_district,
                'birth_place_municipality' => $student->birthplace_municipality,
                'birth_place_city' => $student->birthplace_city,
                'birth_place_country' => $student->birthplaceCountry->name,
                'citizenship' => $student->nationality->name,
                'current_address' => $student->address,
                'mobile_phone' => $student->phone,
                'personal_email' => $student->personal_email,
                'languages' => $languages,
                'high_school' => $student->highSchool?->name,
                'high_school_matriculation_no' => $student->highSchool?->matriculation_no,
                'high_school_diploma_no' => $student->highSchool?->diploma_no,
                'high_school_graduation_date' => $student->highSchool?->graduation_date ? $student->highSchool->graduation_date->format('d.m.Y') : 'N/A',
                'high_school_city' => $student->highSchool?->school_city,
                'high_school_country' => $student->highSchool?->country?->name,
                'high_school_average' => $student->highSchool?->average,
                'high_school_average_vkm' => $student->highSchool?->average_vkm,
                'prev_university_bachelor' => $student->previousUniversity?->school_name,
                'prev_university_matriculation_no' => $student->previousUniversity?->matriculation_no,
                'prev_university_diploma_no' => $student->previousUniversity?->diploma_no,
                'prev_university_graduation_date' => $student->previousUniversity?->graduation_date ? $student->previousUniversity->graduation_date->format('d.m.Y') : 'N/A',
                'prev_university_city' => $student->previousUniversity?->school_city,
                'prev_university_country' => $student->previousUniversity?->country?->name,
                'prev_university_average' => $student->previousUniversity?->average,
                'id_document_type' => $student->id_document_type,
                'id_document_no' => $student->id_personal_number,
                'registration_date' => $student->reg_date ? $student->reg_date->format('d.m.Y') : 'N/A',
                'transfer_type' => $student->transfer?->transfer_type == 1 ? "other university" : "internal transfer",
                'transfer_old_matriculation_no' => $student->transfer?->matricullation_no,
                'transfer_university' => $student->transfer?->from_university,
                'status' => $student->status,
                'termination_reason' => $student->termination?->reason,
                'termination_date' => $student->termination?->date ? $student->termination->date->format('d.m.Y') : 'N/A',
                'graduation_thesis_date' => $student->graduation?->thesis_defence_date ? $student->graduation->thesis_defence_date->format('d.m.Y') : 'N/A',
                'graduation_graduation_date' => $student->graduation?->graduation_date ? $student->graduation->graduation_date->format('d.m.Y') : 'N/A',
                'graduation_decision_date' => $student->graduation?->graduation_decision_date ? $student->graduation->graduation_decision_date->format('d.m.Y') : 'N/A',
                'graduation_decision_no' => $student->graduation?->graduation_decision_number,
                'graduation_diploma_no' => $student->graduation?->graduation_diploma_no,
                'graduation_diploma_date' => $student->graduation?->graduation_issue_date ? $student->graduation->graduation_issue_date->format('d.m.Y') : 'N/A',
                'diploma_withdrawal' => $student->graduation?->diploma_withdrawn,
            ];
        });

        return view('exports.student_affairs.students', compact('students'));
    }

}
