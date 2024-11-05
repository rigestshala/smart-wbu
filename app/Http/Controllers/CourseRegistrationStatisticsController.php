<?php

namespace App\Http\Controllers;

use App\Models\StudentCourseRegistration;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use App\Exports\NotRegisteredStudentsExport;
use Maatwebsite\Excel\Facades\Excel;

class CourseRegistrationStatisticsController extends Controller
{
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            if (Gate::denies('access-course-registration')) {
                return abort(403);
            }
            return $next($request);
        });
    }

    public function index()
    {
        $currentSemesterId = app()->currentSemester->id;

        $courseRegistrations = DB::table('student_course_registrations as scr')
                        ->join('students as s', 's.id', '=', 'scr.student_id')
                        ->join('study_programs as sp', 's.study_program_id', '=', 'sp.id')
                        ->whereNull('scr.deleted_at')
                        ->where('scr.semester_id', $currentSemesterId)
                        ->select('scr.course_reg_status', 'scr.course_reg_updated_by', 'sp.type', 'scr.add_drop_status')
                        ->get();

        $allOngoingStudents = Student::ongoing()->get();

        $bachelorStudentsCount = $allOngoingStudents->where('studyProgram.type', 'bachelor')->count();
        $masterStudentsCount = $allOngoingStudents->where('studyProgram.type', 'master')->count();

        $bachelorRegistrations = $courseRegistrations->where('type', 'bachelor');
        $masterRegistrations = $courseRegistrations->where('type', 'master');

        $bachelorCompleted = $bachelorRegistrations->filter(function ($registration) {
            return $registration->course_reg_status === 'approved' && $registration->course_reg_updated_by === 'advisor';
        })->count();
    
        $masterCompleted = $masterRegistrations->filter(function ($registration) {
            return $registration->course_reg_status === 'approved' && $registration->course_reg_updated_by === 'advisor';
        })->count();

        $bachelorWaitingApproval = $bachelorRegistrations->filter(function ($registration) {
            return $registration->course_reg_status === 'waiting' && $registration->course_reg_updated_by === 'student';
        })->count();
    
        $masterWaitingApproval = $masterRegistrations->filter(function ($registration) {
            return $registration->course_reg_status === 'waiting' && $registration->course_reg_updated_by === 'student';
        })->count();


        $bachelorRejected = $bachelorRegistrations->filter(function ($registration) {
            return $registration->course_reg_status === 'rejected' && $registration->course_reg_updated_by === 'advisor';
        })->count();
    
        $masterRejected = $masterRegistrations->filter(function ($registration) {
            return $registration->course_reg_status === 'rejected' && $registration->course_reg_updated_by === 'advisor';
        })->count();

        $bachelorWaitingOnAddAndDrop = $bachelorRegistrations->filter(function ($registration) {
            return $registration->add_drop_status === 'waiting';
        })->count();
    
        $masterWaitingOnAddAndDrop = $masterRegistrations->filter(function ($registration) {
            return $registration->add_drop_status === 'waiting';
        })->count();

        $notRegisteredBachelor =  $bachelorStudentsCount - ($bachelorCompleted + $bachelorWaitingApproval + $bachelorRejected);
        $notRegisteredMaster =  $masterStudentsCount - ($masterCompleted + $masterWaitingApproval + $masterRejected);

        $bachelorPercent = ($bachelorStudentsCount > 0) ? number_format(($bachelorCompleted / $bachelorStudentsCount) * 100, 2) : 0;
        $masterPercent = ($masterStudentsCount > 0) ? number_format(($masterCompleted / $masterStudentsCount) * 100, 2) : 0;

        $totalStudentsCount = $bachelorStudentsCount + $masterStudentsCount;
        $totalCompleted = $bachelorCompleted + $masterCompleted;
        $overallPercent = ($totalStudentsCount > 0) ? number_format(($totalCompleted / $totalStudentsCount) * 100, 2) : 0;

        return view('course_registration.statistics', [
            'bachelorStudentsCount' => $bachelorStudentsCount,
            'masterStudentsCount' => $masterStudentsCount,
            'bachelorCompleted' => $bachelorCompleted,
            'masterCompleted' => $masterCompleted,
            'bachelorWaitingApproval' => $bachelorWaitingApproval,
            'masterWaitingApproval' => $masterWaitingApproval,
            'bachelorRejected' => $bachelorRejected,
            'masterRejected' => $masterRejected,
            'notRegisteredBachelor' => $notRegisteredBachelor,
            'notRegisteredMaster' => $notRegisteredMaster,
            'bachelorPercent' => $bachelorPercent,
            'masterPercent' => $masterPercent,
            'overallPercent' => $overallPercent,
            'bachelorWaitingOnAddAndDrop' => $bachelorWaitingOnAddAndDrop,
            'masterWaitingOnAddAndDrop' => $masterWaitingOnAddAndDrop,
        ]);
    }

    public function completed($programLevel = null)
    {
        $currentSemesterId = app()->currentSemester->id;

        $courseRegistrations = StudentCourseRegistration::with('student')
            ->where('semester_id', $currentSemesterId)
            ->where('course_reg_status', 'approved')
            ->get();

        if ($programLevel) {
            $courseRegistrations = $courseRegistrations->map(function ($registration) use ($programLevel) {
                $student = $registration->student;
                
                if ($student && $student->studyProgram->type === $programLevel) {
                    return $registration;
                }
                return null;
            })->filter();
        }

        $courseRegistrations = $courseRegistrations->sortBy(function ($registration) {
            return $registration->student->study_program_id ?? 0;
        });

        return view('course_registration.completed', [
            'courseRegistrations' => $courseRegistrations,
            'programLevel' => $programLevel,
        ]);
    }

    public function waiting($programLevel = null)
    {
        $currentSemesterId = app()->currentSemester->id;

        $courseRegistrations = StudentCourseRegistration::with('student')
            ->where('semester_id', $currentSemesterId)
            ->where('course_reg_status', 'waiting')
            ->get();

        if ($programLevel) {
            $courseRegistrations = $courseRegistrations->map(function ($registration) use ($programLevel) {
                $student = $registration->student;
                
                if ($student && $student->studyProgram->type === $programLevel) {
                    return $registration;
                }
                return null;
            })->filter();
        }

        $courseRegistrations = $courseRegistrations->sortBy(function ($registration) {
            return $registration->student->study_program_id ?? 0;
        });

        return view('course_registration.waiting', [ 
            'courseRegistrations' => $courseRegistrations,
            'programLevel' => $programLevel,
        ]);
    }

    public function rejected($programLevel = null)
    {
        $currentSemesterId = app()->currentSemester->id;

        $courseRegistrations = StudentCourseRegistration::with('student')
            ->where('semester_id', $currentSemesterId)
            ->where('course_reg_status', 'rejected')
            ->get();

        if ($programLevel) {
            $courseRegistrations = $courseRegistrations->map(function ($registration) use ($programLevel) {
                $student = $registration->student;
                
                if ($student && $student->studyProgram->type === $programLevel) {
                    return $registration;
                }
                return null;
            })->filter();
        }

        $courseRegistrations = $courseRegistrations->sortBy(function ($registration) {
            return $registration->student->study_program_id ?? 0;
        });

        return view('course_registration.waiting', [ 
            'courseRegistrations' => $courseRegistrations,
            'programLevel' => $programLevel,
        ]);
    }

    public function notRegistered($programLevel = null)
    {
        $currentSemesterId = app()->currentSemester->id;

        $allOngoingStudents = Student::ongoing()->orderBy('study_program_id')->get();

        if ($programLevel) {
            $allOngoingStudents = $allOngoingStudents->filter(function ($student) use ($programLevel) {
                return $student->studyProgram->type === $programLevel;
            });
        }

        $registeredStudents = DB::table('student_course_registrations as scr')
                                ->where('scr.semester_id', $currentSemesterId)
                                ->whereNull('scr.deleted_at')
                                ->select('scr.student_id')
                                ->distinct()
                                ->pluck('student_id');

        $notRegisteredStudents = $allOngoingStudents->filter(function ($student) use ($registeredStudents) {
            return !$registeredStudents->contains($student->id);
        });

        return view('course_registration.not_registered', [
            'notRegisteredStudents' => $notRegisteredStudents,
            'programLevel' => $programLevel,
        ]);
    }

    public function waitingOnAddAndDrop($programLevel = null)
    {
        $currentSemesterId = app()->currentSemester->id;

        $courseRegistrations = StudentCourseRegistration::with('student')
            ->where('semester_id', $currentSemesterId)
            ->where('add_drop_status', 'waiting')
            ->get();

        if ($programLevel) {
            $courseRegistrations = $courseRegistrations->map(function ($registration) use ($programLevel) {
                $student = $registration->student;
                
                if ($student && $student->studyProgram->type === $programLevel) {
                    return $registration;
                }
                return null;
            })->filter();
        }

        $courseRegistrations = $courseRegistrations->sortBy(function ($registration) {
            return $registration->student->study_program_id ?? 0;
        });

        return view('course_registration.waiting_on_add_and_drop', [ 
            'courseRegistrations' => $courseRegistrations,
            'programLevel' => $programLevel,
        ]);
    }

    public function exportNotRegistered($programLevel = null)
    {
        $currentSemesterId = app()->currentSemester->id;
    
        $allOngoingStudents = Student::ongoing()->orderBy('study_program_id')->get();
    
        if ($programLevel) {
            $allOngoingStudents = $allOngoingStudents->filter(function ($student) use ($programLevel) {
                return $student->studyProgram->type === $programLevel;
            });
        }
    
        $registeredStudents = DB::table('student_course_registrations as scr')
                                ->where('scr.semester_id', $currentSemesterId)
                                ->whereNull('scr.deleted_at')
                                ->select('scr.student_id')
                                ->distinct()
                                ->pluck('student_id');
    
        $notRegisteredStudents = $allOngoingStudents->filter(function ($student) use ($registeredStudents) {
            return !$registeredStudents->contains($student->id);
        });
    
        return Excel::download(new NotRegisteredStudentsExport($notRegisteredStudents), 'not_registered_students.xlsx');
    }
}
