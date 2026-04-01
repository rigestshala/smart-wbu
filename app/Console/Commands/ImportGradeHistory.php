<?php

namespace App\Console\Commands;

ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
ini_set('memory_limit', '1024M');

use Illuminate\Console\Command;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use App\Models\Student;
use App\Models\Course;
use App\Models\StudentFinalGrade;
use App\Models\StudentCourse;
use App\Models\AcademicYear;
use App\Models\Semester;
use App\Models\CourseDefinitionVersion;

class ImportGradeHistory extends Command
{
    protected $signature = 'import:grade-history {--folder= : Excel file folder path}';

    protected $description = 'Import grades from NOTAT Excel files, including historiku (grade history) sheets';

    private $gradeMap;

    /**
     * Shared semester cache: semesterKey => Semester model.
     * Populated once before grade processing, shared across all students.
     */
    private $semesterCache = [];

    /**
     * Get semester definition for a given exam type, period, and year.
     * Year is embedded in the name so each academic year gets its own semester records.
     * Dates are sequential so semesters follow one after the other without gaps.
     *
     * Chronological order within academic year YYYY-(YYYY+1):
     *   1. Semestri I              YYYY-10-01  → (YYYY+1)-02-01
     *   2. Riprovim Semestri I     (YYYY+1)-02-02  → (YYYY+1)-02-14
     *   3. Semestri II             (YYYY+1)-02-15  → (YYYY+1)-06-30
     *   4. Riprovim Semestri II    (YYYY+1)-07-01  → (YYYY+1)-07-14
     *   5. Semestri i verës        (YYYY+1)-07-15  → (YYYY+1)-08-31
     *   6. Riprovim                (YYYY+1)-09-01  → (YYYY+1)-09-15
     *   7. Provim Shtesë           (YYYY+1)-09-16  → (YYYY+1)-09-30
     */
    private function getSemesterDef($examType, $period, $yearName)
    {
        preg_match('/(\d{4})-(\d{4})/', $yearName, $m);
        $y0 = $m[1]; // start year
        $y1 = $m[2]; // end year

        $defs = [
            'regular|fall'    => ['name' => "Semestri I {$yearName}",              'name_en' => "Semester 1 {$yearName}",        'type' => 'normal',  'weeks' => 16, 'start' => "{$y0}-10-01", 'end' => "{$y1}-02-01"],
            'resit|fall'      => ['name' => "Riprovim Semestri I {$yearName}",     'name_en' => "Resit Semester 1 {$yearName}",  'type' => 'normal',  'weeks' => 2,  'start' => "{$y1}-02-02", 'end' => "{$y1}-02-14"],
            'regular|spring'  => ['name' => "Semestri II {$yearName}",             'name_en' => "Semester 2 {$yearName}",        'type' => 'normal',  'weeks' => 16, 'start' => "{$y1}-02-15", 'end' => "{$y1}-06-30"],
            'resit|spring'    => ['name' => "Riprovim Semestri II {$yearName}",    'name_en' => "Resit Semester 2 {$yearName}",  'type' => 'normal',  'weeks' => 2,  'start' => "{$y1}-07-01", 'end' => "{$y1}-07-14"],
            'summer|none'     => ['name' => "Semestri i verës {$yearName}",        'name_en' => "Summer Semester {$yearName}",   'type' => 'summer',  'weeks' => 7,  'start' => "{$y1}-07-15", 'end' => "{$y1}-08-31"],
            'resit|none'      => ['name' => "Riprovim {$yearName}",                'name_en' => "Resit {$yearName}",             'type' => 'normal',  'weeks' => 2,  'start' => "{$y1}-09-01", 'end' => "{$y1}-09-15"],
            'additional|none' => ['name' => "Provim Shtesë {$yearName}",           'name_en' => "Additional Exam {$yearName}",   'type' => 'normal',  'weeks' => 2,  'start' => "{$y1}-09-16", 'end' => "{$y1}-09-30"],
        ];

        $key = "{$examType}|{$period}";
        return $defs[$key] ?? $defs['regular|fall'];
    }

    private $stats = [
        'grades_created' => 0,
        'grades_updated' => 0,
        'grades_skipped' => 0,
        'student_courses_created' => 0,
        'courses_created' => 0,
        'semesters_created' => 0,
        'academic_years_created' => 0,
        'students_not_found' => 0,
        'history_entries_created' => 0,
    ];

    public function handle()
    {
        \DB::statement('SET search_path TO grade_history');
        $folderPath = $this->option('folder');

        if (!$folderPath || !is_dir($folderPath)) {
            $this->error("Please provide a valid folder path with --folder");
            return Command::FAILURE;
        }

        $files = glob($folderPath . '/*.xlsx');
        $filesRecursive = glob($folderPath . '/**/*.xlsx');
        $files = array_unique(array_merge($files, $filesRecursive));

        if (empty($files)) {
            $this->error("No .xlsx files found in {$folderPath}");
            return Command::FAILURE;
        }

        $this->gradeMap = collect(config('evaluation.wbu.current.pre-summer-2025'));

        $this->info("Found " . count($files) . " Excel file(s) to process.");
        $this->newLine();

        // -------------------------------------------------------
        // Phase 1: Parse all files into memory, collect semester keys
        // -------------------------------------------------------
        $this->info("Phase 1: Parsing Excel data and collecting semesters...");

        $allGradeSheets = [];    // array of parsed student-grade arrays
        $allHistorikuEntries = []; // flat array of historiku entries
        $semesterKeys = [];      // unique semester keys needed

        foreach ($files as $file) {
            $this->info("  Scanning: {$file}");
            $spreadsheet = IOFactory::load($file);

            foreach ($spreadsheet->getSheetNames() as $sheetName) {
                $sheet = $spreadsheet->getSheetByName($sheetName);

                if (stripos($sheetName, 'historiku') !== false) {
                    $entries = $this->parseHistorikuSheet($sheet, $sheetName);
                    foreach ($entries as $entry) {
                        $semesterKeys[] = $entry['semester_key'];
                    }
                    $allHistorikuEntries = array_merge($allHistorikuEntries, $entries);
                } else {
                    $parsed = $this->parseGradeSheet($sheet, $sheetName);
                    foreach ($parsed as $studentData) {
                        foreach ($studentData['grades'] as $gradeInfo) {
                            $semesterKeys[] = $gradeInfo['semester_key'];
                        }
                    }
                    $allGradeSheets[] = $parsed;
                }
            }

            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);
        }

        $semesterKeys = array_unique($semesterKeys);
        usort($semesterKeys, [$this, 'compareSemesterKeys']);
        $this->info("  Found " . count($semesterKeys) . " unique semester keys");
        $this->info("  Found " . count($allHistorikuEntries) . " historiku entries");
        $this->newLine();

        // -------------------------------------------------------
        // Phase 2: Create all semesters from collected keys
        // -------------------------------------------------------
        $this->info("Phase 2: Creating semesters...");

        foreach ($semesterKeys as $key) {
            $this->ensureSemesterInCache($key);
        }

        $this->info("  Semester cache has " . count($this->semesterCache) . " entries ({$this->stats['semesters_created']} newly created)");
        $this->newLine();

        // -------------------------------------------------------
        // Phase 3: Import grades using cached semesters
        // -------------------------------------------------------
        $this->info("Phase 3: Importing grades...");

        // 3a: Regular grade sheets
        foreach ($allGradeSheets as $sheetStudents) {
            foreach ($sheetStudents as $studentData) {
                $this->processStudentGrades($studentData);
            }
        }

        // 3b: Historiku entries
        foreach ($allHistorikuEntries as $entry) {
            $this->processHistoryEntry($entry);
        }

        $this->newLine();
        $this->info("========================================");
        $this->info("IMPORT SUMMARY");
        $this->info("========================================");
        foreach ($this->stats as $key => $value) {
            $this->info(str_pad(str_replace('_', ' ', ucfirst($key)), 30) . ": {$value}");
        }

        return Command::SUCCESS;
    }

    // =========================================================
    // Phase 1: Parsing (no DB writes)
    // =========================================================

    /**
     * Parse a regular grade sheet into an in-memory array.
     * Returns array of student data with grades keyed by course code.
     */
    private function parseGradeSheet($sheet, $sheetName)
    {
        $highestColumn = $sheet->getHighestColumn();
        $highestRow = $sheet->getHighestRow();

        $startCol = Coordinate::columnIndexFromString('E');
        $endCol = Coordinate::columnIndexFromString($highestColumn);
        $startRow = 7;

        // Collect students
        $students = [];
        $endRow = $startRow;

        for ($row = $startRow; $row <= $highestRow; $row++) {
            $studentId = trim((string) $sheet->getCell("B{$row}")->getValue());
            $studentName = trim((string) $sheet->getCell("C{$row}")->getValue());
            $studentSurname = trim((string) $sheet->getCell("D{$row}")->getValue());

            if (strpos($studentId, "WBU") !== 0) {
                continue;
            }

            $students[$row] = [
                'student_id' => $studentId,
                'first_name' => $studentName,
                'last_name' => $studentSurname,
                'grades' => [],
            ];
            $endRow = $row;
        }

        if (empty($students)) {
            $this->warn("  No students found in sheet: {$sheetName}");
            return [];
        }

        $this->info("  [{$sheetName}] Found " . count($students) . " students");

        // Read grades per course column
        $currentYear = null;
        $currentSemester = null;

        for ($colIndex = $startCol; $colIndex <= $endCol; $colIndex += 2) {
            $col = Coordinate::stringFromColumnIndex($colIndex);

            $yearValue = $sheet->getCell($col . "1")->getValue();
            if ($yearValue !== null && $yearValue !== '') {
                $currentYear = $this->extractYearName($yearValue);
            }

            $semesterValue = $sheet->getCell($col . "2")->getValue();
            if ($semesterValue !== null && $semesterValue !== '') {
                $currentSemester = $this->extractSemesterPeriod($semesterValue);
            }

            $courseCode = trim((string) $sheet->getCell($col . "3")->getValue());
            $courseName = trim((string) $sheet->getCell($col . "4")->getValue());
            $ects = (int) $sheet->getCell($col . "5")->getValue();

            if ($courseCode === "TOTAL ECTS" || $courseCode === '') {
                break;
            }

            $semesterKey = $this->buildSemesterKey($currentYear, 'regular', $currentSemester ?? 'fall');

            for ($row = $startRow; $row <= $endRow; $row++) {
                if (!isset($students[$row])) {
                    continue;
                }

                $grade = $sheet->getCell($col . $row)->getValue();
                if ($grade === '' || $grade === null) {
                    continue;
                }

                $letterGradeCol = Coordinate::stringFromColumnIndex($colIndex + 1);
                $letterGrade = $sheet->getCell($letterGradeCol . $row)->getValue();

                $students[$row]['grades'][$courseCode] = [
                    'course_name' => $courseName,
                    'ects' => $ects,
                    'grade' => $grade,
                    'lettergrade' => $letterGrade,
                    'semester_key' => $semesterKey,
                ];
            }
        }

        return array_values($students);
    }

    /**
     * Parse a historiku sheet into a flat array of entries.
     * Each entry has: student_id, first_name, last_name, course_code, grade, semester_key.
     */
    private function parseHistorikuSheet($sheet, $sheetName)
    {
        $highestRow = $sheet->getHighestRow();
        $entries = [];

        $currentStudentId = null;
        $currentFirstName = null;
        $currentLastName = null;
        $currentCourseCode = null;

        for ($row = 2; $row <= $highestRow; $row++) {
            $type = trim((string) $sheet->getCell("A{$row}")->getValue());
            $semester = trim((string) $sheet->getCell("B{$row}")->getValue());
            $year = trim((string) $sheet->getCell("C{$row}")->getValue());
            $studentId = trim((string) $sheet->getCell("D{$row}")->getValue());
            $firstName = trim((string) $sheet->getCell("E{$row}")->getValue());
            $lastName = trim((string) $sheet->getCell("F{$row}")->getValue());
            $courseCode = trim((string) $sheet->getCell("G{$row}")->getValue());
            $grade = $sheet->getCell("H{$row}")->getValue();

            // Skip empty rows
            if ($type === '' && $grade === null) {
                continue;
            }

            // New student/course group
            if ($studentId !== '' && $studentId !== null) {
                $currentStudentId = $studentId;
                $currentFirstName = $firstName;
                $currentLastName = $lastName;
                $currentCourseCode = $courseCode;
            }

            if ($currentStudentId === null || $currentCourseCode === null) {
                continue;
            }

            if ($grade === null || $grade === '') {
                continue;
            }

            $yearName = $this->extractYearName($year);
            if ($yearName === null) {
                continue;
            }

            $examType = $this->mapExamType($type);
            $period = $this->mapHistorikuPeriod($semester);
            $semesterKey = $this->buildSemesterKey($yearName, $examType, $period);

            $entries[] = [
                'student_id' => $currentStudentId,
                'first_name' => $currentFirstName,
                'last_name' => $currentLastName,
                'course_code' => $currentCourseCode,
                'grade' => $grade,
                'semester_key' => $semesterKey,
            ];
        }

        $this->info("  [{$sheetName}] Parsed " . count($entries) . " history entries");
        return $entries;
    }

    // =========================================================
    // Semester key building and resolution
    // =========================================================

    /**
     * Build a unique semester key from year, exam type, and period.
     * e.g. "2022-2023|regular|fall" or "2023-2024|resit|none"
     */
    private function buildSemesterKey($yearName, $examType, $period)
    {
        return "{$yearName}|{$examType}|{$period}";
    }

    /**
     * Parse a semester key back into its parts.
     */
    private function parseSemesterKey($key)
    {
        [$yearName, $examType, $period] = explode('|', $key);
        return compact('yearName', 'examType', 'period');
    }

    /**
     * Sort order within an academic year:
     *  1. Semestri I          (regular fall)
     *  2. Riprovim Semestri I (resit fall)
     *  3. Semestri II         (regular spring)
     *  4. Riprovim Semestri II(resit spring)
     *  5. Semestri i verës    (summer)
     *  6. Riprovim            (resit, no period)
     *  7. Provim Shtesë       (additional)
     */
    private const SEMESTER_ORDER = [
        'regular|fall'    => 1,
        'resit|fall'      => 2,
        'regular|spring'  => 3,
        'resit|spring'    => 4,
        'summer|none'     => 5,
        'resit|none'      => 6,
        'additional|none' => 7,
    ];

    /**
     * Compare two semester keys for sorting.
     * Sorts by year first, then by chronological order within the year.
     */
    private function compareSemesterKeys($a, $b)
    {
        $pa = $this->parseSemesterKey($a);
        $pb = $this->parseSemesterKey($b);

        // Sort by year first
        $yearCmp = strcmp($pa['yearName'], $pb['yearName']);
        if ($yearCmp !== 0) {
            return $yearCmp;
        }

        // Same year — sort by semester order
        $orderA = self::SEMESTER_ORDER["{$pa['examType']}|{$pa['period']}"] ?? 99;
        $orderB = self::SEMESTER_ORDER["{$pb['examType']}|{$pb['period']}"] ?? 99;

        return $orderA <=> $orderB;
    }

    /**
     * Map a historiku Lloji (type) to an exam type for semester resolution.
     */
    private function mapExamType($type)
    {
        $type = strtolower(trim($type));

        if (str_contains($type, 'resit')) {
            return 'resit';
        }
        if (str_contains($type, 'additional')) {
            return 'additional';
        }
        if (str_contains($type, 'summer')) {
            return 'summer';
        }

        // "Nota 1", "Repeat" → regular semester
        return 'regular';
    }

    /**
     * Map a historiku Semester column to a period.
     * "Fall" → "fall", "Spring" → "spring", "-" or "" → "none"
     */
    private function mapHistorikuPeriod($semester)
    {
        $semester = strtolower(trim($semester));

        if ($semester === '-' || $semester === '') {
            return 'none';
        }
        if (str_contains($semester, 'fall')) {
            return 'fall';
        }
        if (str_contains($semester, 'spring')) {
            return 'spring';
        }

        return 'none';
    }

    /**
     * Extract the semester period from a grade sheet row 2 label.
     * "Fall Semester" → "fall", "Spring Semester" → "spring"
     */
    private function extractSemesterPeriod($value)
    {
        if ($value === null || $value === '') {
            return 'fall';
        }

        $value = strtolower(trim((string) $value));

        if (str_contains($value, 'fall') || str_contains($value, 'vjeshtë')) {
            return 'fall';
        }
        if (str_contains($value, 'spring') || str_contains($value, 'pranverë')) {
            return 'spring';
        }
        if (str_contains($value, 'summer') || str_contains($value, 'verë')) {
            return 'summer';
        }

        return 'fall';
    }

    // =========================================================
    // Phase 2: Semester creation (shared map → commit to DB)
    // =========================================================

    /**
     * Ensure a semester exists in the cache (and DB) for the given key.
     */
    private function ensureSemesterInCache($key)
    {
        if (isset($this->semesterCache[$key])) {
            return;
        }

        ['yearName' => $yearName, 'examType' => $examType, 'period' => $period] = $this->parseSemesterKey($key);

        // Find or create academic year
        $academicYear = AcademicYear::firstWhere('name', $yearName);

        if ($academicYear === null) {
            preg_match('/(\d{4})-(\d{4})/', $yearName, $matches);
            $startYear = $matches[1];
            $endYear = $matches[2];

            $academicYear = AcademicYear::create([
                'name' => $yearName,
                'start_date' => "{$startYear}-10-01",
                'end_date' => "{$endYear}-09-30",
            ]);
            $this->stats['academic_years_created']++;
            $this->info("  Created academic year: {$yearName}");
        }

        // Look up semester definition (year-aware)
        $def = $this->getSemesterDef($examType, $period, $yearName);

        // Find or create semester
        $semester = Semester::where('year_id', $academicYear->id)
            ->where('name', $def['name'])
            ->first();

        if ($semester === null) {
            $semester = Semester::create([
                'year_id' => $academicYear->id,
                'name' => $def['name'],
                'name_en' => $def['name_en'],
                'week_count' => $def['weeks'],
                'start_date_bachelor' => $def['start'],
                'end_date_bachelor' => $def['end'],
                'start_date_master' => $def['start'],
                'end_date_master' => $def['end'],
                'type' => $def['type'],
            ]);
            $this->stats['semesters_created']++;
            $this->info("  Created semester: {$def['name']} [{$def['start']} → {$def['end']}]");
        }

        $this->semesterCache[$key] = $semester;
    }

    /**
     * Get a semester from the cache by its key.
     */
    private function getCachedSemester($key)
    {
        return $this->semesterCache[$key] ?? null;
    }

    // =========================================================
    // Phase 3: Grade processing (uses cached semesters)
    // =========================================================

    /**
     * Process a student's grades from a regular grade sheet.
     */
    private function processStudentGrades($studentData)
    {
        $student = $this->findStudent($studentData['student_id'], $studentData['first_name'], $studentData['last_name']);
        if ($student === null) {
            return;
        }

        foreach ($studentData['grades'] as $courseCode => $grade) {
            $semesterRecord = $this->getCachedSemester($grade['semester_key']);
            if ($semesterRecord === null) {
                $this->stats['grades_skipped']++;
                continue;
            }

            $course = $this->findOrCreateCourse($courseCode, $grade['course_name'], $grade['ects']);

            $gradeData = $this->resolveGrade($grade['grade']);
            if ($course === null || $gradeData === null) {
                $this->warn("  Could not resolve grade '{$grade['grade']}' for student {$studentData['student_id']}, course {$courseCode}");
                $this->stats['grades_skipped']++;
                continue;
            }

            if ($grade['lettergrade'] === 'NA') {
                $gradeData['letter'] = 'NA';
            }

            $this->upsertFinalGrade($student, $course, $semesterRecord, $gradeData);
            $this->ensureStudentCourse($student, $course, $semesterRecord);

            $this->stats['grades_created']++;
        }
    }

    /**
     * Process a single historiku entry.
     */
    private function processHistoryEntry($entry)
    {
        $student = $this->findStudent($entry['student_id'], $entry['first_name'], $entry['last_name']);
        if ($student === null) {
            return;
        }

        $semesterRecord = $this->getCachedSemester($entry['semester_key']);
        if ($semesterRecord === null) {
            $this->stats['grades_skipped']++;
            return;
        }

        $course = $this->findOrCreateCourse($entry['course_code']);

        $gradeData = $this->resolveGrade($entry['grade']);
        if ($gradeData === null) {
            $this->warn("  Could not resolve grade '{$entry['grade']}' for student {$entry['student_id']}, course {$entry['course_code']}");
            $this->stats['grades_skipped']++;
            return;
        }

        $this->upsertFinalGrade($student, $course, $semesterRecord, $gradeData);
        $this->ensureStudentCourse($student, $course, $semesterRecord);

        $this->stats['history_entries_created']++;
    }

    /**
     * Create or update a StudentFinalGrade record.
     * Rule: a real grade (F, D, C, etc.) is never overwritten by NA.
     */
    private function upsertFinalGrade($student, $course, $semester, $gradeData)
    {
        $existing = StudentFinalGrade::where([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'exam_session_id' => $semester->id,
        ])->first();

        if ($existing === null) {
            StudentFinalGrade::create([
                'student_id' => $student->id,
                'course_id' => $course->id,
                'exam_session_id' => $semester->id,
                'course_type' => 'normal',
                'grade_type' => true,
                'grade_point' => (float) $gradeData['min_point'],
                'grade_letter' => $gradeData['letter'],
                'grade_over_four' => $gradeData['overfour'],
                'grade_over_ten' => $gradeData['overten'],
                'is_na' => $gradeData['letter'] === 'NA',
            ]);
            return;
        }

        // Determine if we should update
        $shouldUpdate = false;

        if ($existing->grade_over_ten != $gradeData['overten']) {
            // Different numeric grade — always update
            $shouldUpdate = true;
        } elseif ($existing->grade_letter !== $gradeData['letter']) {
            // Same overten but different letter (NA vs F — both overten=4)
            // Only update if the new grade is NOT NA (never overwrite a real grade with NA)
            $shouldUpdate = $gradeData['letter'] !== 'NA';
        }

        if ($shouldUpdate) {
            $existing->update([
                'grade_point' => (float) $gradeData['min_point'],
                'grade_letter' => $gradeData['letter'],
                'grade_over_four' => $gradeData['overfour'],
                'grade_over_ten' => $gradeData['overten'],
                'is_na' => $gradeData['letter'] === 'NA',
            ]);
            $this->stats['grades_updated']++;
        }
    }

    /**
     * Ensure a StudentCourse record exists.
     */
    private function ensureStudentCourse($student, $course, $semester)
    {
        $exists = StudentCourse::where([
            'student_id' => $student->id,
            'semester_id' => $semester->id,
            'course_id' => $course->id,
        ])->exists();

        if (!$exists) {
            StudentCourse::create([
                'student_id' => $student->id,
                'semester_id' => $semester->id,
                'course_id' => $course->id,
                'is_editable' => false,
            ]);
            $this->stats['student_courses_created']++;
        }
    }

    // =========================================================
    // Helpers
    // =========================================================

    /**
     * Find a student by number, falling back to name match.
     */
    private function findStudent($studentNumber, $firstName, $lastName)
    {
        $student = Student::where('number', $studentNumber)->first();

        if ($student === null) {
            $student = Student::where('first_name', $firstName)
                ->where('last_name', $lastName)
                ->first();

            if ($student) {
                $this->info("  Student {$studentNumber} not found by number, matched by name: {$firstName} {$lastName} (#{$student->number})");
                $student->number = $studentNumber;
                $student->save();
            } else {
                $this->error("  Student not found: {$studentNumber} ({$firstName} {$lastName})");
                $this->stats['students_not_found']++;
                return null;
            }
        }

        return $student;
    }

    /**
     * Find a course by code, or create one.
     * When creating, looks up course_definition_versions for a matching code+ects
     * (lowest id) to use as version_id.
     */
    private function findOrCreateCourse($courseCode, $courseName = null, $ects = null)
    {
        $course = Course::where('code', $courseCode)->first();
        if ($course !== null) {
            return $course;
        }

        $this->warn("  Course {$courseCode} not found, creating...");

        // Find the matching course_definition_version (same code + ects, lowest id)
        $versionQuery = CourseDefinitionVersion::where('code', $courseCode);

        if ($ects !== null) {
            $versionQuery->where('ects', $ects);
        }

        $version = $versionQuery->orderBy('id')->first();

        // If no exact code+ects match, try just by code
        if ($version === null && $ects !== null) {
            $version = CourseDefinitionVersion::where('code', $courseCode)
                ->orderBy('id')
                ->first();
        }

        $course = Course::create([
            'code' => $courseCode,
            'semester_id' => 1,
            'department_id' => $version->department_id ?? 1,
            'name' => $courseName ?? $version->name ?? $courseCode,
            'name_en' => $version->name_en ?? null,
            'ects' => $ects ?? $version->ects ?? null,
            'version_id' => $version->id ?? null,
        ]);

        if ($version) {
            $this->info("  Linked to course_definition_version #{$version->id} ({$version->code}, ECTS: {$version->ects})");
        } else {
            $this->warn("  No matching course_definition_version found for {$courseCode}");
        }

        $this->stats['courses_created']++;
        return $course;
    }

    /**
     * Extract "2022-2023" from a cell value like "Term : Academic Year 2022-2023".
     */
    private function extractYearName($value)
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (preg_match('/(\d{4})-(\d{4})/', (string) $value, $matches)) {
            return $matches[0];
        }

        return null;
    }

    /**
     * Resolve a grade value (over ten) to its full grade data from the grading scale.
     */
    private function resolveGrade($grade)
    {
        if ($grade === 'NA' || $grade === 'na') {
            $g = collect($this->gradeMap->get('normal'))->where('overten', 4)->first();
            if ($g) {
                $g['letter'] = 'NA';
            }
            return $g;
        }

        $numericGrade = is_numeric($grade) ? (int) $grade : null;

        if ($numericGrade === null) {
            return null;
        }

        $g = collect($this->gradeMap->get('normal'))->where('overten', $numericGrade)->first();

        return $g ?: null;
    }
}