<?php

namespace App\Console\Commands;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ini_set('memory_limit', '1024M');


use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class ExtractExcelGrades extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'extract:excel-grades {--folder= : Excel file folder path}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {

        $folderPath = $this->option('folder');

        $files = glob($folderPath . '/**/*.xlsx');

        foreach ($files as $file) {

            // if($file == '/Users/rshala/Desktop/NOTATv2/Notat 2022-2023/NOTAT_Ba_PIND_2022-2023.xlsx') {
            //     continue;
            // }
            // if($file == '/Users/rshala/Desktop/NOTATv2/Notat 2022-2023/NOTAT_Master_2022-2023.xlsx'){
            //     continue;
            // }
            // if($file == '/Users/rshala/Desktop/NOTATv2/Notat 2023-2024/NOTAT_Medicine_2023-2024.xlsx') {
            //     continue;
            // }
            // if($file == '/Users/rshala/Desktop/NOTATv2/Notat 2023-2024/NOTAT_Master_2023-2024.xlsx') {
            //     continue;
            // }
            // if($file == '/Users/rshala/Desktop/NOTATv2/Notat 2023-2024/NOTAT_Ba_PIND_2023-2024.xlsx') {
            //     continue;
            // }


            // if($file == '/Users/rshala/Desktop/NOTAT/Notat 2022-2023/NOTAT_Ba_PIND_2022-2023.xlsx') {
            //     continue;
            // }
            // if($file == '/Users/rshala/Desktop/NOTAT/Notat 2022-2023/NOTAT_Master_2022-2023.xlsx'){
            //     continue;
            // }
            // if($file == '/Users/rshala/Desktop/NOTAT/Notat 2023-2024/NOTAT_Medicine_2023-2024.xlsx') {
            //     continue;
            // }
            // if($file == '/Users/rshala/Desktop/NOTAT/Notat 2023-2024/NOTAT_Master_2023-2024.xlsx') {
            //     continue;
            // }
            // if($file == '/Users/rshala/Desktop/NOTAT/Notat 2023-2024/NOTAT_Ba_PIND_2023-2024.xlsx') {
            //     continue;
            // }

            $this->info("Processing: {$file}");

            $spreadsheet = IOFactory::load($file);

            $programs = [];
            $gradeMap = collect(config('evaluation.wbu.current.default.normal'));

            $currentYear = null;

            foreach ($spreadsheet->getSheetNames() as $sheetName) {

                $sheet = $spreadsheet->getSheetByName($sheetName);
                $highestColumn = $sheet->getHighestColumn();
                $highestRow = $sheet->getHighestRow();
        
                $this->info("Processing: {$sheetName}");

                // --- Read course metadata ---
                // Row 3: course codes
        
                $startCol = Coordinate::columnIndexFromString('E');
                $endCol = Coordinate::columnIndexFromString($highestColumn);
        
                $startRow = 7;
                $endRow = $highestRow;
        
                $students = [];

        
                for ($row = $startRow; $row <= $highestRow; $row++) {
                    $studentId = trim((string) $sheet->getCell("B$row")->getValue());
                    $studentName = trim((string) $sheet->getCell("C$row")->getValue());
                    $studentSurname = trim((string) $sheet->getCell("D$row")->getValue());
        
                    // Only consider IDs starting with WBU
                    if (strpos($studentId, "WBU") !== 0) {
                        continue;
                    }
                    $students[$row] = ['student_id' => $studentId, 'grades' => [], 'first_name' => $studentName, 'last_name' => $studentSurname];
                    $endRow = $row; 
                }
        
                for ($colIndex = $startCol; $colIndex <= $endCol; $colIndex += 2) {
                    $col = Coordinate::stringFromColumnIndex($colIndex);
        
                    $currentYear = $sheet->getCell($col . "1")->getValue() ?? $currentYear;

                    $courseCode = trim((string) $sheet->getCell($col . "3")->getValue());
                    $courseName = trim((string) $sheet->getCell($col . "4")->getValue());
                    $ects = (int) $sheet->getCell($col . "5")->getValue();
        
                    if ($courseCode === "TOTAL ECTS" || $courseCode == ""){
                        $highestColumn = $col;
                        $endCol = Coordinate::columnIndexFromString($col);
                        break;
                    }
                    
                    for($row = $startRow; $row <= $endRow; $row++){
                        
                        $grade = $sheet->getCell($col . $row)->getValue();
                        if($grade === "" || $grade === null){
                            continue;
                        }

                        $letterGradeIndex = Coordinate::stringFromColumnIndex($colIndex + 1);
                        $letterGrade = $sheet->getCell($letterGradeIndex . $row)->getValue();

                        $students[$row]['grades'][$courseCode] = [
                            'course_name' => $courseName,
                            'ects' => $ects,
                            'grade' => $grade,
                            'lettergrade' => $letterGrade,
                            'year' => $currentYear,
                        ];
                    }            
                }

                $programs[$sheetName] = $students;
            }

            collect($programs)->flatten(1)->each(function ($studentData) use ($gradeMap) {

                $this->info("Processing: {$studentData['student_id']}");

                $studentNumber = $studentData['student_id'];
                $student = \App\Models\Student::where('number', $studentNumber)->first();

                $testStudent = \App\Models\Student::query()
                    ->where('first_name', $studentData['first_name'])
                    ->where('last_name', $studentData['last_name'])
                    ->first();

                if($student?->id !== $testStudent?->id) $this->error("MISMATCH student {$studentNumber} and {$testStudent?->number} [{$studentData['first_name']} {$studentData['last_name']}]");

                if($student == null){
                    $this->error("Student not found: {$studentNumber}");


                    // Find by name and surname 
                    $student = \App\Models\Student::query()
                        ->where('first_name', $studentData['first_name'])
                        ->where('last_name', $studentData['last_name'])
                        ->first();


                    if($student) {
                        $student->number = $studentNumber;
                        $student->save();
                        $this->info("Student updated with number: {$studentNumber}");
                    }
                    else {
                        return;
                    }
                }

                foreach($studentData['grades'] as $courseCode => $grade){

                    $_grade =$grade['grade']  === 'NA' ? 4 : $grade['grade'];

                    $g = collect($gradeMap)->where('overten', $_grade)->first();

                    if(!isset($g['min_point'])) {
                        $this->error(json_encode($grade));
                        return;
                    }
                                    
                    if($grade['lettergrade'] === 'NA') {
                        // $g['grade_type'] = false;
                        $g['letter'] = 'NA';
                    }
                    // else {
                        // $g['grade_type'] = true;
                    // }


                    // $grade['grade'] = $g['overten'];
                    // $grade['gpa'] = $g['overfour'];
                    // $grade['lettergrade'] = $grade['letter'];
                    $_year = $grade['year'];
                    if(strpos($grade['year'], '2022-') !== false) {
                        $_year = \App\Models\AcademicYear::firstWhere('name', '2022-2023');
                    }
                    if(strpos($grade['year'], '2023-') !== false) {
                        $_year = \App\Models\AcademicYear::firstWhere('name', '2023-2024');
                    }
                    if(strpos($grade['year'], '2024-') !== false) {
                        $_year = \App\Models\AcademicYear::firstWhere('name', '2024-2025');
                    }   
                    if(strpos($grade['year'], '2025-') !== false) {
                        $_year = \App\Models\AcademicYear::firstWhere('name', '2025-2026');
                    }


                    $examSession = $_year->semesters()->first();


                    $course = \App\Models\Course::where([
                        'code' => $courseCode,
                        'semester_id' => 1,
                    ])->first();

                    if($course === null) {
                        if ($this->confirm("Course {$courseCode} (semester: {$examSession->id}) for {$student->number} not found. Create?")) {
                            $course = \App\Models\Course::create([
                                'code' => $courseCode,
                                'semester_id' => 1,
                                'department_id' => 1,
                                'name' => $grade['course_name'],
                                'ects' => $grade['ects'],
                            ]);
                        }
                        else {
                            $this->error("Course {$courseCode} for {$student->number} not found. Skipping.");
                            continue;
                        }
                    }
                    
                    
                    $studentFinalGrade = \App\Models\StudentFinalGrade::where([
                            'student_id' => $student->id,
                            'course_id' => $course->id,
                            'exam_session_id' => $examSession->id,
                    ])->first();

                    if($studentFinalGrade !== null && $studentFinalGrade->grade_over_ten != $g['overten']) {

                        $this->warn("Student final grade for {$student->number} and {$course->code} already exists. Updating.");
                        $studentFinalGrade = \App\Models\StudentFinalGrade::updateOrCreate([
                            'student_id' => $student->id,
                            'course_id' => $course->id,
                            'exam_session_id' => $examSession->id,
                            'course_type' => 'normal',
                            'grade_type' => true, // $g['grade_type'],
                            'grade_point' => ((float) $g['min_point']),
                            'grade_letter' => $g['letter'],
                            'grade_over_four' => $g['overfour'],
                            'grade_over_ten' => $g['overten'],
                            //'deleted_at' => now(),
                            'is_na' => false, // TODO: work on this
                        ]);
                    }
 
                    if($studentFinalGrade === null) {
                        if ($this->confirm("Student final grade for {$student->number} and {$course->code} not found. Create?")) {
                            $studentFinalGrade = \App\Models\StudentFinalGrade::create([
                                'student_id' => $student->id,
                                'course_id' => $course->id,
                                'exam_session_id' => $examSession->id,
                                'course_type' => 'normal',
                                'grade_type' => true, // $g['grade_type'],
                                'grade_point' => ((float) $g['min_point']),
                                'grade_letter' => $g['letter'],
                                'grade_over_four' => $g['overfour'],
                                'grade_over_ten' => $g['overten'],
                                //'deleted_at' => now(),
                                'is_na' => false, // TODO: work on this
                            ]); 
                        }
                        else {
                            $this->error("Student final grade for {$student->number} and {$course->code} not found. Skipping.");
                            continue;
                        }
                    }

                    $studentCourse = \App\Models\StudentCourse::where([
                        'student_id' => $student->id,
                        'semester_id' => $examSession->id,
                        'course_id' => $course->id,
                    ])->first();
                    
                    if($studentCourse === null) {
                        if ($this->confirm("Student course for {$student->number} and {$course->code} not found. Create?")) {
                            $studentCourse = \App\Models\StudentCourse::create([
                                'student_id' => $student->id,
                                'semester_id' => $examSession->id,
                                'course_id' => $course->id,
                                'is_editable' => false,
                            ]); 
                        }
                        else {
                            $this->error("Student course for {$student->number} and {$course->code} not found. Skipping.");
                            continue;
                        }
                    }
                    
                    $studentCourse = \App\Models\StudentCourse::where([
                            'student_id' => $student->id,
                            'semester_id' => $examSession->id,
                            'course_id' => $course->id,
                        ])->first();
                    
                    if($studentCourse === null) {
                        $studentCourse = \App\Models\StudentCourse::create([
                            'student_id' => $student->id,
                            'semester_id' => $examSession->id,
                            'course_id' => $course->id,
                            'is_editable' => false,
                        ]); 
                    }
                }
            });

            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);
        }
        

            
        return Command::SUCCESS;
    }
}
