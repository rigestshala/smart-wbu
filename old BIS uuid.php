<?php

require __DIR__ . '/vendor/autoload.php';

// use Ramsey\Uuid;

$databaseName = '_uys_2024_02_09';
$databaseUser = 'majdanoz';
$databasePass = 't$aF7Uf?fevu=acha7';

$conn = new \PDO("pgsql:host=localhost;port=5432;dbname=${databaseName};user=${databaseUser};password=${databasePass}");
$conn->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

$tables = [
    'course_exams' => ['id' => 'exam_id', 'children' => ['student_exam_grades', 'exam_list_generation']],
    'syllabuses' => ['id' => 'syllabus_id', 'children' => ['syllabus_outlines', 'syllabus_outcomes']],
    'syllabus_outlines' => ['id' => 'outline_id'],
    'syllabus_outcomes' => ['id' => 'outcome_id'],
    'course_textbooks'  => ['id' => 'textbook_id'],
    'course_references' => ['id' => 'reference_id'],
    'course_attendances' => ['id' => 'attendance_id', 'children' => ['course_attendance_details']],
    'course_attendance_details' => ['id' => 'attendance_detail_id'],
    'student_exam_grades' => ['id' => 'grade_id'],
    'student_course_registration' => ['id' => 'student_course_reg_id', 'children' => ['student_course_registration_messages']],
    'student_courses' => ['id' => 'student_course_id'],
];

function checkTableHasUuid($tableName, $uuidColumnName) {
    global $conn;
    $sql = "SELECT COUNT(*) as count FROM information_schema.columns WHERE table_name = '$tableName' AND column_name = '$uuidColumnName';";
    $statement = $conn->query($sql);
    $count = $statement->fetch()['count'];
    return $count > 0;
}

// create all uuid columns
foreach($tables as $tableName => $tableData) {
    $newUuidColumnName = str_replace("_id", "_uuid", $tableData['id']);
    if(checkTableHasUuid($tableName, $newUuidColumnName)) continue;
    print($tableName . "\n");
    $sql = "ALTER TABLE $tableName ADD $newUuidColumnName uuid default NULL;";
    $conn->query($sql);
    
    $sql = "CREATE UNIQUE INDEX $newUuidColumnName ON $tableName ($newUuidColumnName);";
    $conn->query($sql);

    if(!isset($tableData['children'])) continue;

    foreach($tableData['children'] as $child) {
        if(checkTableHasUuid($child, $newUuidColumnName)) continue 2;
        $sql = "ALTER TABLE $child ADD $newUuidColumnName uuid default NULL;";
        $conn->query($sql);

        $sql = "CREATE INDEX $newUuidColumnName ON $child ($newUuidColumnName);";
        $conn->query($sql);
    }
}


foreach($tables as $tableName => $tableData) {
    print("Working on table: " . $tableName . "\n");
    $stmt = $conn->query("SELECT count(*) as count FROM $tableName;");
    $count = $stmt->fetch()['count'];

    $oldKeyName = $tableData['id'];
    $newKeyName = str_replace("_id", "_uuid", $tableData['id']);
    
    $stmt = $conn->query("SELECT $oldKeyName FROM $tableName WHERE $newKeyName IS NULL;");
    $i = 1;
    $startTime = microtime(true);
    while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
        $attendanceId = $row[$oldKeyName];
        $uuid = \Ramsey\Uuid\Uuid::uuid4();
    
        $sql = "UPDATE $tableName SET $newKeyName = '${uuid}' WHERE $oldKeyName = ${attendanceId} AND $newKeyName IS NULL;";
        $conn->query($sql);
    
        if(isset($tableData['children'])) {
            foreach($tableData['children'] as $child) 
            {
                // print("\tChild: " . $child . "\n");
                if(isset(array_keys($tables)[$child])) {
                    $internalUuid = \Ramsey\Uuid\Uuid::uuid4();
                    $internalOldKey = $tables[$child]['id'];
                    $internalNewKey = str_replace("_id", "_uuid", $internalOldKey);
                    $sql = "UPDATE $child SET $internalNewKey = '$internalUuid', $newKeyName = '${uuid}' WHERE $oldKeyName = ${attendanceId} AND $newKeyName IS NULL;";
                }else {
                    $sql = "UPDATE $child SET $newKeyName = '${uuid}' WHERE $oldKeyName = ${attendanceId} AND $newKeyName IS NULL;";
                }
                $conn->query($sql);
            }
        }
    
        if($i%10000 == 0){
            $ratio = $i/$count;
            $now = microtime(true);
            $estimatedTime = ($ratio / ($now - $startTime)) / (10**-6) / 60;  // min
            print("Finished iteration ($i) - ". round($ratio*100, 2) . "% - ".round($estimatedTime,1) ." minutes remaining \n");
    
        }
        $i++;
    }
}    




print("done");

die();
/*
require __DIR__ . '/vendor/autoload.php';

// use Ramsey\Uuid;

$databaseName = '_uys_2024_02_09';
$databaseUser = 'majdanoz';
$databasePass = 't$aF7Uf?fevu=acha7';

$conn = new \PDO("pgsql:host=localhost;port=5432;dbname=${databaseName};user=${databaseUser};password=${databasePass}");
$conn->setAttribute(\PDO::ATTR_ERRMODE, \PDO::ERRMODE_EXCEPTION);

$stmt = $conn->query("SELECT attendance_id FROM course_attendances;");

$sqlBag = [];

$i = 1;
while ($row = $stmt->fetch(\PDO::FETCH_ASSOC)) {
    $attendanceId = $row['attendance_id'];
    $uuid = \Ramsey\Uuid\Uuid::uuid4();

    $sql1_start = "UPDATE course_attendances SET attendance_uuid=(CASE ";
    $sql1_end = "END);";
    $sql2_start = "UPDATE course_attendance_details SET attendance_uuid=(CASE ";
    $sql2_end = "END);";

    $sqlBag[] = "WHEN attendance_id = ${attendanceId} THEN '${uuid}'::uuid ";

    if($i%1 == 0) {
        $sql = implode(" ", $sqlBag);
        $finalSql = $sql1_start . $sql . $sql1_end;
        // $conn->query($finalSql);
        $finalSql = $sql2_start . $sql . $sql2_end;
        // $conn->query($finalSql);
        print($finalSql);
        break;
        $sqlBag = [];
        print "Ran iteration ${i}";
    }
    $i++;
}




print("done");
*/

// SELECT table_name, column_name FROM information_schema.columns WHERE column_name LIKE '%_uuid';

// UNDO
// ALTER TABLE "table_name" DROP "column_name";
// ALTER TABLE "course_attendance_details" DROP "attendance_uuid";
// ALTER TABLE "course_attendances" DROP "attendance_uuid";
// ALTER TABLE "course_exams" DROP "exam_uuid";
// ALTER TABLE "syllabuses" DROP "syllabus_uuid";
// ALTER TABLE "course_references" DROP "reference_uuid";
// ALTER TABLE "course_attendance_details" DROP "attendance_detail_uuid";
// ALTER TABLE "student_exam_grades" DROP "grade_uuid";
// ALTER TABLE "student_course_registration" DROP "student_course_reg_uuid";
// ALTER TABLE "student_courses" DROP "student_course_uuid";
// ALTER TABLE "student_exam_grades" DROP "exam_uuid";
// ALTER TABLE "exam_list_generation" DROP "exam_uuid";
// ALTER TABLE "syllabus_outlines" DROP "syllabus_uuid";
// ALTER TABLE "syllabus_outcomes" DROP "syllabus_uuid";
// ALTER TABLE "student_course_registration_messages" DROP "student_course_reg_uuid";
// ALTER TABLE "syllabus_outlines" DROP "outline_uuid";
// ALTER TABLE "syllabus_outcomes" DROP "outcomes_uuid";
// ALTER TABLE "course_textbooks" DROP "textbook_uuid";