<?php

namespace App\Http\Controllers\Personnel\StudentAffairs\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentGraduation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Graduation extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param Student $student
     * @return view
     */
    public function create(Student $student)
    {
        return view('student_affairs.student.graduation.create', compact('student'));
    }

    public function store(Student $student, Request $request)
    {
        $request->validate([
            'graduation_date' => 'required|date|date_format:Y-m-d',
            'graduation_decision_date' => 'required|date|date_format:Y-m-d',
            'graduation_decision_number' => 'required|string',
            // 'thesis_defence_date' => 'required|date|date_format:Y-m-d',
            // 'graduation_diploma_no' => 'required|string',
            // 'graduation_issue_date' => 'required|date|date_format:Y-m-d',
        ]);

        try {
            DB::beginTransaction();
    
            $studentGraduation = $request->input();
            $studentGraduation['diploma_withdrawn'] = $request->has('diploma_withdrawn');

            // TODO: remove student from ongoing google group
            StudentGraduation::updateOrCreate(['student_id' => $student->id], $studentGraduation);
            $student->update(['status' => 'graduated']);

            DB::commit();
            return redirect()->route('student.graduation.create', $student)->with('status', ['type' => 'success', 'title' => 'Saved successfully!']);
        
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('status', ['type' => 'error', 'title' => 'Error, contact IT office']);
        }
    }
}
