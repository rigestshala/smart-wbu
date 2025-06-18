<?php

namespace App\Http\Controllers;

use App\Exports\StudentCardApplicationsExport;
use App\Exports\StudentRegistrationsExport;
use App\Exports\FinanceReportExport;
use App\Models\Student;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Gate;
use App\Exports\CoursesExport;
use App\Models\AcademicYear;
use App\Models\Semester;
use Illuminate\Support\Facades\Cache;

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

    public function export_semester_courses() 
    {
        if (Gate::denies('human_resources')){
            abort(403);
        }
        
        $currentDate = now()->format('d_m_Y');
        $fileName = "semester_courses_{$currentDate}.xlsx";
        return Excel::download(new CoursesExport, $fileName);
    }


    public function export_finance_report($programLevel) 
    {
        if (Gate::denies('finance')) {
            abort(403);
        }

        $currentDate = now()->format('d_m_Y');
        $fileName = "{$programLevel}_students_report_{$currentDate}.xlsx";
    
        return Excel::download(new FinanceReportExport($programLevel), $fileName);
    }

    public function finance_report_view($programLevel) 
    {
        if ( !(auth()->user()->is_finance && auth()->user()->is_chancellor) ){
            abort(403);
        }

        $students = Student::whereHas('studyProgram', function($query) use ($programLevel) {
            $query->where('type', $programLevel);
        })
        ->with(['studyProgram', 'highSchool', 'previousUniversity'])
        ->orderByDesc('number')
        ->get()
        ->map(function ($student) {
	
            $average_cache_key = 'average_xzy' . $student->id;
            $ects_comp_cache_key = 'ects_comp_xyz' . $student->id;

            // Attempt to get data from cache
            // $averageCGPAFormatted = \Cache::forget($average_cache_key);
            // $ectsCompleted = \Cache::forget($ects_comp_cache_key);
            $averageCGPAFormatted = Cache::get($average_cache_key);
            $ectsCompleted = Cache::get($ects_comp_cache_key);

            // If cache is empty or you want to force refresh, calculate the average and ECTS
            if ($averageCGPAFormatted === null || $ectsCompleted === null) {
                $transcript = (new \App\Services\Beder\TranscriptManager)->getTranscript($student, 'detailed');
                
                if ($transcript !== null) {
                    $totals = $transcript->getTranscriptTotals();
                    $averageCGPAFormatted = number_format($totals['overall_overfour_average'] ?? 0, 2);
                    $ectsCompleted = $totals['overall_ects_comp'] ?? 0;

                    // Store the new values in cache
                    Cache::put($average_cache_key, $averageCGPAFormatted);
                    Cache::put($ects_comp_cache_key, $ectsCompleted);
                } else {
                    // If no transcript data available
                    $averageCGPAFormatted = null;
                    $ectsCompleted = null;
                }
            }

            $scholarshipFeesTable = $student->fees()->orderBy('year_id')->latest()->first();
            $useFeesTable = $scholarshipFeesTable && $scholarshipFeesTable->official_amount != 0;

            // $scholarshipPercent = $useFeesTable ? 
            //     ($scholarshipFeesTable->scholarship_percent ?: $scholarshipFeesTable->discount_percent) : 
            //     ($student->scholarship_percent ?: $student->discount_percent ?: 0);

            // Determine scholarship percent from the scholarship fees table or student model
            if ($useFeesTable) {
                // If the scholarship percentage is not zero, use it
                if ($scholarshipFeesTable->scholarship_percent != 0.00) {
                    $scholarshipPercent = $scholarshipFeesTable->scholarship_percent;
                }
                // If the scholarship percentage is zero and discount percent is not zero, use the discount percent
                elseif ($scholarshipFeesTable->discount_percent != 0) {
                    $scholarshipPercent = $scholarshipFeesTable->discount_percent;
                }
                // If both are zero, set scholarship percent to 0
                else {
                    $scholarshipPercent = 0;
                }
            } else {
                // If no fees table is available, check the student model directly
                if ($student->scholarship_percent != 0.00) {
                    $scholarshipPercent = $student->scholarship_percent;
                }
                // If scholarship percent is zero and discount percent is not zero, use the discount percent
                elseif ($student->discount_percent != 0) {
                    $scholarshipPercent = $student->discount_percent;
                }
                // If both are zero, set scholarship percent to 0
                else {
                    $scholarshipPercent = 0;
                }
            }

    
            return [
                'id_number' => $student->number,
                'matriculation_no' => $student->matriculation_number,
                'name' => $student->first_name,
                'father_name' => $student->father_name,
                'surname' => $student->last_name,
                'email' => $student->email,
                'birthdate' => $student->birthdate ? $student->birthdate->format('d/m/Y') : 'N/A',
                'gender' => $student->translated_gender,
                'program_name' => $student->studyProgram->name,
                'department_name' => $student->studyProgram->name,
                'faculty_name' => $student->studyProgram->department->faculty->name,
                'year_of_study' => $student->current_class,
                'maritial_status' => $student->translated_marital_status,
                'birth_place_district' => $student->translated_birthplace_zone,
                'birth_place_municipality' => $student->birthplace_municipality,
                'birth_place_city' => $student->birthplace_city,
                'birth_place_country' => $student->birthplaceCountry->name,
                'citizenship' => $student->nationality->name,
                'current_address' => $student->address,
                'mobile_phone' => $student->phone,
                'personal_email' => $student->personal_email,
                'high_school' => $student->highSchool?->school_name,
                'high_school_matriculation_no' => $student->highSchool?->matriculation_no,
                'high_school_diploma_no' => $student->highSchool?->diploma_no,
                'high_school_graduation_date' => $student->highSchool?->graduation_date ? $student->highSchool->graduation_date->format('d/m/Y') : 'N/A',
                'high_school_city' => $student->highSchool?->school_city,
                'high_school_country' => $student->highSchool?->country?->name,
                'high_school_average' => $student->highSchool?->average,
                'high_school_average_vkm' => $student->highSchool?->average_vkm,
                'prev_university_bachelor' => $student->previousUniversity?->school_name,
                'prev_university_matriculation_no' => $student->previousUniversity?->matriculation_no,
                'prev_university_diploma_no' => $student->previousUniversity?->diploma_no,
                'prev_university_graduation_date' => $student->previousUniversity?->graduation_date ? $student->previousUniversity->graduation_date->format('d/m/Y') : 'N/A',
                'prev_university_city' => $student->previousUniversity?->school_city,
                'prev_university_country' => $student->previousUniversity?->country?->name,
                'prev_university_average' => $student->previousUniversity?->average,
                'id_document_type' => $student->id_document_type,
                'id_document_no' => $student->id_personal_number,
                'registration_date' => $student->reg_date ? $student->reg_date->format('d/m/Y') : '',
                'registration_year' => $student->reg_date->year,
                'status' => $student->status,
		        'average' => $averageCGPAFormatted,
                'program_fee' => $student->program_fee,
                'scholarship_type' => $student->scholarship->name ?? null,
                'scholarship_percent' => $scholarshipPercent,
            ];
        });

        return view('exports.finance.students', compact('students'));
    
        return Excel::download(new FinanceReportExport($programLevel), $fileName);
    }

    public function export_students($programType) 
    {
        if (Gate::denies('student_affairs')) {
            abort(403);
        }

        // ExportStudentsJob::dispatch($programType);

        ini_set('max_execution_time', 300);

        $students = Student::whereHas('studyProgram', function($query) use ($programType) {
            $query->where('type', $programType);
        })
        ->with(['studyProgram', 'languageInfo.language', 'highSchool', 'previousUniversity', 'transfer', 'termination', 'graduation'])
        ->orderByDesc('number')
        ->get()
        ->map(function ($student) {
	
        $average_cache_key = 'average_xzy' . $student->id;
        $ects_comp_cache_key = 'ects_comp_xyz' . $student->id;

        // Attempt to get data from cache
        // $averageCGPAFormatted = \Cache::forget($average_cache_key);
        // $ectsCompleted = \Cache::forget($ects_comp_cache_key);
        $averageCGPAFormatted = Cache::get($average_cache_key);
        $ectsCompleted = Cache::get($ects_comp_cache_key);

        // If cache is empty or you want to force refresh, calculate the average and ECTS
        if ($averageCGPAFormatted === null || $ectsCompleted === null) {
            $transcript = (new \App\Services\Beder\TranscriptManager)->getTranscript($student, 'detailed');
            
            if ($transcript !== null) {
                $totals = $transcript->getTranscriptTotals();
                $averageCGPAFormatted = number_format($totals['overall_overfour_average'] ?? 0, 2);
                $ectsCompleted = $totals['overall_ects_comp'] ?? 0;

                // Store the new values in cache
                Cache::put($average_cache_key, $averageCGPAFormatted);
                Cache::put($ects_comp_cache_key, $ectsCompleted);
            } else {
                // If no transcript data available
                $averageCGPAFormatted = null;
                $ectsCompleted = null;
            }
        }
            

            $scholarshipFeesTable = $student->fees()->orderBy('year_id')->latest()->first();
            $useFeesTable = $scholarshipFeesTable && $scholarshipFeesTable->official_amount != 0;

            // $scholarshipPercent = $useFeesTable ? 
            //     ($scholarshipFeesTable->scholarship_percent ?: $scholarshipFeesTable->discount_percent) : 
            //     ($student->scholarship_percent ?: $student->discount_percent ?: 0);

            // Determine scholarship percent from the scholarship fees table or student model
            if ($useFeesTable) {
                // If the scholarship percentage is not zero, use it
                if ($scholarshipFeesTable->scholarship_percent != 0.00) {
                    $scholarshipPercent = $scholarshipFeesTable->scholarship_percent;
                }
                // If the scholarship percentage is zero and discount percent is not zero, use the discount percent
                elseif ($scholarshipFeesTable->discount_percent != 0) {
                    $scholarshipPercent = $scholarshipFeesTable->discount_percent;
                }
                // If both are zero, set scholarship percent to 0
                else {
                    $scholarshipPercent = 0;
                }
            } else {
                // If no fees table is available, check the student model directly
                if ($student->scholarship_percent != 0.00) {
                    $scholarshipPercent = $student->scholarship_percent;
                }
                // If scholarship percent is zero and discount percent is not zero, use the discount percent
                elseif ($student->discount_percent != 0) {
                    $scholarshipPercent = $student->discount_percent;
                }
                // If both are zero, set scholarship percent to 0
                else {
                    $scholarshipPercent = 0;
                }
            }
    
            return [
                'id_number' => $student->number,
                'faculty_name' => $student->studyProgram->department->faculty->name,
                'program_name' => $student->studyProgram->name,
                'year_of_study' => $student->current_class,
                'matriculation_no' => $student->matriculation_number,
                'matriculation_register_no' => $student->matriculation_register_no,
                'name' => $student->first_name,
                'father_name' => $student->father_name,
                'surname' => $student->last_name,
                'email' => $student->email,
                'birthdate' => $student->birthdate ? $student->birthdate->format('d/m/Y') : 'N/A',
                'gender' => $student->translated_gender,
                'maritial_status' => $student->translated_marital_status,
                'birth_place_district' => $student->translated_birthplace_zone,
                'birth_place_municipality' => $student->birthplace_municipality,
                'birth_place_city' => $student->birthplace_city,
                'birth_place_country' => $student->birthplaceCountry->name,
                'citizenship' => $student->nationality->name,
                'current_address' => $student->address,
                'mobile_phone' => $student->phone,
                'personal_email' => $student->personal_email,
                // 'languages' => $languages,
                'high_school' => $student->highSchool?->school_name,
                'high_school_matriculation_no' => $student->highSchool?->matriculation_no,
                'high_school_diploma_no' => $student->highSchool?->diploma_no,
                'high_school_graduation_date' => $student->highSchool?->graduation_date ? $student->highSchool->graduation_date->format('d/m/Y') : 'N/A',
                'high_school_city' => $student->highSchool?->school_city,
                'high_school_country' => $student->highSchool?->country?->name,
                'high_school_average' => $student->highSchool?->average,
                'high_school_average_vkm' => $student->highSchool?->average_vkm,
                'prev_university_bachelor' => $student->previousUniversity?->school_name,
                'prev_university_matriculation_no' => $student->previousUniversity?->matriculation_no,
                'prev_university_diploma_no' => $student->previousUniversity?->diploma_no,
                'prev_university_graduation_date' => $student->previousUniversity?->graduation_date ? $student->previousUniversity->graduation_date->format('d/m/Y') : 'N/A',
                'prev_university_city' => $student->previousUniversity?->school_city,
                'prev_university_country' => $student->previousUniversity?->country?->name,
                'prev_university_average' => $student->previousUniversity?->average,
                'id_document_type' => $student->id_document_type,
                'id_document_no' => $student->id_personal_number,
                'registration_date' => $student->reg_date ? $student->reg_date->format('d/m/Y') : 'N/A',
                'transfer_type' => $student->transfer ? ($student->transfer->transfer_type == 1 ? "other university" : "internal transfer") : '',
                'transfer_old_matriculation_no' => $student->transfer?->matricullation_no,
                'transfer_university' => $student->transfer?->from_university,
                'status' => $student->status,
                'termination_reason' => $student->termination?->reason,
                'termination_date' => $student->termination?->date ? $student->termination->date->format('d/m/Y') : 'N/A',
                'graduation_thesis_date' => $student->graduation?->thesis_defence_date ? $student->graduation->thesis_defence_date->format('d/m/Y') : 'N/A',
                'graduation_graduation_date' => $student->graduation?->graduation_date ? $student->graduation->graduation_date->format('d/m/Y') : 'N/A',
                'graduation_decision_date' => $student->graduation?->graduation_decision_date ? $student->graduation->graduation_decision_date->format('d/m/Y') : 'N/A',
                'graduation_decision_no' => $student->graduation?->graduation_decision_number,
                'graduation_diploma_no' => $student->graduation?->graduation_diploma_no,
                'graduation_diploma_date' => $student->graduation?->graduation_issue_date ? $student->graduation->graduation_issue_date->format('d/m/Y') : 'N/A',
                'graduation_diploma_register_no' => $student->graduation?->diploma_register_no,
                'diploma_withdrawal' => $student->graduation?->diploma_withdrawn,
		        'ects_completed' => $ectsCompleted,
		        'average' => $averageCGPAFormatted,
                'program_fee' => $student->program_fee,
                'scholarship_percent' => $scholarshipPercent,
                'scholarship_type' => $student->scholarship->name ?? null,
                'to_be_paid' => $useFeesTable ? $scholarshipFeesTable->remaining_amount : $student->calculated_fee,
            ];
        });

        return view('exports.student_affairs.students', compact('students'));
    }


    public function export_students_new() 
    {
        $academicYear = AcademicYear::findOrFail(13);
        $semesters = Semester::where('year_id', $academicYear->id)->get();

        ini_set('max_execution_time', 300);

        // dd($semesters);
        $programType = 'bachelor';
        $students = Student::whereHas('studyProgram', function($query) use ($programType) {
            $query->where('type', $programType);
        })
        ->whereHas('finalGrades', function($query) use ($semesters) {
            $query->whereIn('exam_session_id', $semesters->pluck('id'));
        })
        ->with(['studyProgram', 'transfer', 'termination', 'graduation'])
        ->get()
        ->map(function ($student) use ($semesters, $academicYear){

            $transcript = (new \App\Services\Beder\TranscriptManager)->getTranscript($student, 'detailed');
            // dd($transcript->getTranscriptData());
            if ($transcript !== null) {
                $totals = $transcript->getTranscriptTotals();
                $transcriptData = $transcript->getTranscriptData();
                $semesterIds = $semesters->pluck('id')->toArray();
                $filteredData = $transcriptData->filter(function ($value, $key) use ($semesterIds) {
                    return in_array($key, $semesterIds);
                });
                dd($filteredData->toArray());
                $averageCGPAFormatted = number_format($totals['overall_overfour_average'] ?? 0, 2);
                $ectsCompleted = $totals['overall_ects_comp'] ?? 0;
            } else {
                // If no transcript data available
                $averageCGPAFormatted = null;
                $ectsCompleted = null;
            }

            $semesterRows = $semesters->map(function($semester) use ($student, $academicYear) {
                // You can adjust the logic to fetch the specific data for each semester if needed
                return [
                    'semester_name' => $semester->name . ' / ' . $academicYear->name,
                    'ects_completed' => 70,//$student->getEctsForSemester($semester), // Assuming you have a method to get ECTS for a student for this semester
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
                'gender' => $student->translated_gender,
                'maritial_status' => $student->translated_marital_status,
                'birth_place_district' => $student->birthplace_district,
                'birth_place_municipality' => $student->birthplace_municipality,
                'birth_place_city' => $student->birthplace_city,
                'birth_place_country' => $student->birthplaceCountry->name,
                'citizenship' => $student->nationality->name,
                'id_document_type' => $student->id_document_type,
                'id_document_no' => $student->id_personal_number,
                'registration_date' => $student->reg_date ? $student->reg_date->format('d/m/Y') : 'N/A',
                'transfer_type' => $student->transfer ? ($student->transfer->transfer_type == 1 ? "other university" : "internal transfer") : '',
                'transfer_old_matriculation_no' => $student->transfer?->matricullation_no,
                'transfer_university' => $student->transfer?->from_university,
                'status' => $student->status,
                'termination_reason' => $student->termination?->reason,
                'termination_date' => $student->termination?->date ? $student->termination->date->format('d/m/Y') : 'N/A',
                'graduation_thesis_date' => $student->graduation?->thesis_defence_date ? $student->graduation->thesis_defence_date->format('d/m/Y') : 'N/A',
                'graduation_graduation_date' => $student->graduation?->graduation_date ? $student->graduation->graduation_date->format('d/m/Y') : 'N/A',
                'graduation_decision_date' => $student->graduation?->graduation_decision_date ? $student->graduation->graduation_decision_date->format('d/m/Y') : 'N/A',
                'graduation_decision_no' => $student->graduation?->graduation_decision_number,
                'graduation_diploma_no' => $student->graduation?->graduation_diploma_no,
                'graduation_diploma_date' => $student->graduation?->graduation_issue_date ? $student->graduation->graduation_issue_date->format('d/m/Y') : 'N/A',
                'diploma_withdrawal' => $student->graduation?->diploma_withdrawn,
                'semesters' => $semesterRows,
                'ects_completed' => $ectsCompleted,
                'average' => $averageCGPAFormatted,
            ];
        });

        return view('exports.student_affairs.students_new', compact('students', 'semesters', 'academicYear'));
    }

}
