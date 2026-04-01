<?php

namespace App\Http\Controllers\Personnel\StudentAffairs\Student;

use App\Http\Controllers\Controller;
use App\Models\Student;
use App\Models\StudentTerminationReason;

class Show extends Controller
{
    /**
     * Handle the incoming request.
     *
     * @param Student $student
     * @return view
     */
    public function __invoke(Student $student)
    {
        $terminationReasons = StudentTerminationReason::all();

        if(isset($_GET['transcriptaudit'])) {
            $initialHash = \DB::select("SELECT md5(string_agg(row_data, '')) AS slice_hash
                FROM (
                SELECT row_to_json(student_final_grades.*)::text AS row_data
                FROM student_final_grades
                WHERE exam_session_id < 15
                    AND deleted_at IS NULL
                ORDER BY id
                ) sub
            ");

            $otherHash = \DB::select("SELECT
                student_id,
                exam_session_id,
                academic_years.name as year,
                semesters.name as semester,
                md5(string_agg(row_to_json(student_final_grades.*)::text, '' ORDER BY student_final_grades.id)) AS slice_hash
                FROM student_final_grades
                INNER JOIN semesters ON student_final_grades.exam_session_id = semesters.id
                INNER JOIN academic_years ON semesters.year_id = academic_years.id
                WHERE exam_session_id >= 15
                AND student_final_grades.deleted_at IS NULL  -- optional, to exclude soft-deleted records
                GROUP BY student_id, exam_session_id, academic_years.name, semesters.name
                ");

            // as table

            print("<table style='border-collapse: collapse;'>");
            //INITIAL
            print("<tr><td style='border: 1px solid black; padding: 5px;'>initial import</td><td style='border: 1px solid black; padding: 5px;'>" . $initialHash[0]->slice_hash . "</td></tr>");
            foreach ($otherHash as $row) {
                print("<tr>");
                print("<td style='border: 1px solid black; padding: 5px;'>" . $row->semester .  "/" .$row->year ."</td>");
                print("<td style='border: 1px solid black; padding: 5px;'>" . $row->slice_hash . "</td>");
                print("</tr>");
            }
            print("</table>");
            die();
        }

        if (isset($_GET['transcriptdetailedaudit'])) {
            // Initial hash: all data before exam_session_id 15
            $initialHashes = \DB::select("
                SELECT
                    students.number,
                    md5(string_agg(row_to_json(student_final_grades.*)::text, '' ORDER BY student_final_grades.id)) AS slice_hash
                FROM student_final_grades
                INNER JOIN students ON student_final_grades.student_id = students.id
                WHERE exam_session_id < 15
                  AND student_final_grades.deleted_at IS NULL
                GROUP BY student_id, students.number 
            ");
        
            // One hash per student for data with exam_session_id >= 15
            $studentHashes = \DB::select("
                SELECT
                    students.number,
                    academic_years.name as year,
                    semesters.name as semester,
                    md5(string_agg(row_to_json(student_final_grades.*)::text, '' ORDER BY student_final_grades.id)) AS slice_hash
                FROM student_final_grades
                INNER JOIN students ON student_final_grades.student_id = students.id
                INNER JOIN semesters ON student_final_grades.exam_session_id = semesters.id
                INNER JOIN academic_years ON semesters.year_id = academic_years.id
                WHERE exam_session_id < 15
                  AND student_final_grades.deleted_at IS NULL
                GROUP BY student_id, students.number, academic_years.name, semesters.name
            ");
        
            // Print as table
            print("<table style='border-collapse: collapse;'>");
        
            // Initial hash row
            foreach ($initialHashes as $row) {
                print("<tr>");
                print("<td style='border: 1px solid black; padding: 5px;'>Initial Import</td>");
                print("<td style='border: 1px solid black; padding: 5px;'>Student ID: " . $row->number . "</td>");
                print("<td style='border: 1px solid black; padding: 5px;'>" . $row->slice_hash . "</td>");
                print("</tr>");
            }
        
            // Per-student hashes
            foreach ($studentHashes as $row) {
                print("<tr>");
                print("<td style='border: 1px solid black; padding: 5px;'>" . $row->semester . " / " . $row->year . "</td>");
                print("<td style='border: 1px solid black; padding: 5px;'>Student ID: " . $row->number . "</td>");
                print("<td style='border: 1px solid black; padding: 5px;'>" . $row->slice_hash . "</td>");
                print("</tr>");
            }
        
            print("</table>");
            die();
        }
        
        return view('students.show', compact('student', 'terminationReasons'));
    }
}
