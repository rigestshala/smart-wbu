<?php
public function calculate_overall_grades($course_id, $semester_id, $student_id=0){

            $response = $this->response;

            $examsdata = $this->get_exams($course_id, $semester_id);

            if ($examsdata['status']){

                $exams = $examsdata['data'];
                $response['data']['exams'] = $exams;

                /*
                WHEN exam_type=1 THEN 'Midterm Exam'
                WHEN exam_type=2 THEN 'Quiz'
                WHEN exam_type=3 THEN 'Project'
                WHEN exam_type=4 THEN 'Term Project'
                WHEN exam_type=5 THEN 'Lab. Project'
                WHEN exam_type=6 THEN 'Final Exam'
                WHEN exam_type=7 THEN 'Class Participation'
                */
                $exam_types = array('1'=>'midterm_percent',
                                    '2'=>'quiz_percent',
                                    '3'=>'project_percent',
                                    '4'=>'term_project_percent',
                                    '5'=>'lab_percent',
                                    '6'=>'final_percent',
                                    '7'=>'attendance_percent'
                                    );
                
                // Duhet bërë tek resources/lang/
                $translation_map = array('midterm'=>'Gjysmë finale',
                                    '2'=>'Kuize',
                                    '3'=>'Projekte',
                                    '4'=>'Projekte semestrale',
                                    '5'=>'Punë laboratori',
                                    '6'=>'Provimi final',
                                    '7'=>'Pjesëmarrja në mësim'
                                    );

                $sql    = "SELECT
                                course_code,
                                midterm_percent,
                                quiz_percent,
                                project_percent,
                                term_project_percent,
                                lab_percent,
                                attendance_percent,
                                final_percent
                            FROM  courses c
                            WHERE
                                c.course_id='$course_id' AND
                                c.semester_id='$semester_id' AND
                                c.status=1 AND
                                c.deletedflag=0;";

                $course = $this->db->query_one($sql, $hd);

                // Master apo Bachelor?
                $program_type_id = $this->get_course_program_type($course['course_code']);

                // Këtë e ndryshojmë se kemi direkt tek course model
                $thesis_courses = unserialize(THESIS_COURSES);
                $course['is_thesis'] = false;
                if (in_array(strtolower($course['course_code']), $thesis_courses)){
                    $course['program_type'] = 2;
                    $course['attendance_required'] = 0;
                    $course['is_thesis'] = true;
                    $course['save_button'] = false; // nuk e përdorim më. Përdorej për të ruajtur notën e tezës paraprakisht.
                } else {
                    

                    // nuk e mbaj mend ku i ruajmë attendance requirements, po do sugjeroja tek conf/general ose diçka e ngjashme
                    if ($program_type_id==2){
                        $course['program_type'] = 2;
                        $course['attendance_required'] = ATTENDANCE_REQUIRED_PERCENT_MASTER;
                    } else {
                        $course['program_type'] = 1;
                        $course['attendance_required'] = ATTENDANCE_REQUIRED_PERCENT_BACHELOR;
                    }
                }

                // nga studentcourse
                $studentsdata   = $this->get_students($course_id, $semester_id, $student_id);

                $student_obj    = new student();

                if ($studentsdata['status']){

                    $students_temp = $studentsdata['data'];
                    $students = array();

                    foreach($students_temp as $s){

                        $s = [
                            'grades'
                            'attendance'
                            'overall'
                        ]
                        $se = array();

                        // nuk ke pse i bën kështu, po si t'a shohësh ti të arsyeshme
                        foreach($exams as $k=>$e){
                            $se['exam_'.$e['exam_id']]['grade'] = null;
                            $se['exam_'.$e['exam_id']]['grade_letter'] = null;
                            $se['exam_'.$e['exam_id']]['grade_type'] = 1;
                            $se['exam_'.$e['exam_id']]['is_attended'] = null;
                            $se['exam_'.$e['exam_id']]['percent'] = $course[$exam_types[intval($e['exam_type'])]];
                            $se['exam_'.$e['exam_id']]['scale'] = intval($e['exam_over_point']);
                            $se['exam_'.$e['exam_id']]['exam_order'] = $e['exam_order'];
                            $se['exam_'.$e['exam_id']]['exam_date'] = $e['exam_date'];
                            $se['exam_'.$e['exam_id']]['exam_type'] = $e['exam_type'];
                            $se['exam_'.$e['exam_id']]['exam_type_text'] = $e['exam_type_text'];
                        }

                        #attendance
                        $s['attendance'] = $student_obj->get_course_attendance($course_id, $semester_id, $s['student_id']);
                        #$s['is_repeat'] = $student_obj->get_course_repeat_status($course_id, $semester_id, $s['student_id']);


                        // initializimi bosh
                        $overall = array();
                        $overall['grade'] = null;
                        $overall['grade_letter'] = null;
                        $overall['grade_over_four'] = null;
                        $overall['grade_type'] = 1;

                        $s['overall'] = $overall;
						$s['overall']['all_na'] = true;

                        $s['grades'] = $se;
                        $students[$s['student_id']] = $s;
                    }

                    foreach($exams as $k=>$e){

                        $gradesdata = $this->get_exam_grades($e['exam_id'], $course_id, $semester_id, $student_id);

                        if ($gradesdata['status']){

                            $student_grades = $gradesdata['data']['students'];

                            foreach($student_grades as $g){

                                $students[$g['student_id']]['is_repeat'] = $g['course_status']['is_repeat'];
                                $students[$g['student_id']]['is_attended'] = $g['course_status']['attended'];

                                if ($e['exam_type']==6 
                                    && $g['attendance']['percent']<$course['attendance_required'] 
                                    && ($g['course_status']['is_repeat']==false 
                                    || ($g['course_status']['is_repeat']==true && $g['course_status']['attended']==false)) // ['attended'] është old attendance që bëmë dje
                                ){

                                    // NA ËSHTË TYPE 2 në student_final_grades:
                                    // Përdor SQL mëposhtë për të parë të gjitha kombinimet e mundshme. 
                                    // Mos mendo për notat U, S, EX, NI, T se disa nuk kanë më vlerë, disa vijnë më vonë.
                                    // -- SQL --
                                    // SELECT DISTINCT(grade_letter, grade_type) from student_final_grades where deletedflag = 0 group by (grade_letter, grade_type)
                                    // -- END SQL --

                                    // COMMENT: $s['overall']['all_na'] mbetet TRUE (jemi brenda një loop për të gjitha notat e studentit)

                                    $students[$g['student_id']]['overall']['grade'] = 0;
                                    $students[$g['student_id']]['overall']['grade_letter'] = 'NA';
                                    $students[$g['student_id']]['overall']['grade_type'] = 2;
                                    $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade'] = 0;
                                    $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade_type'] = 2;
                                    $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade_letter'] = 'NA';
                                } else {
                                    
                                    if ($g['grade']['student_attended']==='0' && $g['grade']['grade_point']!==null ) {
                                       // COMMENT: $s['overall']['all_na'] mbetet TRUE 
                                        $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade'] = 0;
                                        $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade_type'] = 2;
                                        $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade_letter'] = 'NA';
                                    } elseif ($g['grade']['student_attended']===null && $g['grade']['grade_point']===null ) {
                                        // COMMENT: $s['overall']['all_na'] BËHET FALSE!!! (edhe pse nota nuk ekziston)
                                        $students[$g['student_id']]['overall']['all_na'] = false; ##
                                        $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade'] = null;
                                        $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade_type'] = 1;
                                        $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade_letter'] = null;
                                    } elseif ($g['grade']['grade_type']==2 && $g['grade']['grade_letter']!=null ) { // I DHE P
                                        // COMMENT: $s['overall']['all_na'] BËHET FALSE!!! (ka të paktën një notë JO NA)
                                        $students[$g['student_id']]['overall']['all_na'] = false; ##
                                        $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade'] = 0;
                                        $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade_type'] = 2;
                                        $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade_letter'] = $g['grade']['grade_letter'];
                                        $students[$g['student_id']]['overall']['grade'] = 0;
                                        $students[$g['student_id']]['overall']['grade_letter'] = $g['grade']['grade_letter'];
                                        $students[$g['student_id']]['overall']['grade_type'] = 2;
                                    } else { // s'është as NA as I as P
                                        // COMMENT: $s['overall']['all_na'] BËHET FALSE!!! (ka të paktën një notë JO NA)

										#print_r($g);
                                        $students[$g['student_id']]['overall']['all_na'] = false; ##
                                        $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['grade'] = $g['grade']['grade_point'];
                                    }
                                }

                                $students[$g['student_id']]['grades']['exam_'.$e['exam_id']]['is_attended'] = $g['grade']['student_attended'];
                                $students[$g['student_id']]['is_repeat'] = $g['course_status']['is_repeat'];
                            }



                        } else {

                            $response['status'] = false;
                            $response['mesg'][] = $gradesdata['mesg'];

                        }
                    }
					foreach($students as $k=>$s){

                        // NËSE studenti i ka të gjitha notat e provimeve NA duhet të zgjedhim mes NA dhe F.
                        // Nëse ka marrë pjesë në leksion herën e kaluar (është repeat) atëherë i vendosim F (ka ngelur provimet, po e ka frekuentuar)

                        // KJO PJESA DUHET SQARUAR ME Administratën se ka paqartësi në si do sillemi në provime shtesë psh.
						if ($students[$s['student_id']]['overall']['all_na']==true) {
                            if (($students[$s['student_id']]['is_repeat']==false || ($students[$s['student_id']]['is_repeat']==true && $students[$s['student_id']]['is_attended']==false))) {
                                $students[$s['student_id']]['overall']['grade'] = 0;
                                $students[$s['student_id']]['overall']['grade_letter'] = 'NA';
                                $students[$s['student_id']]['overall']['grade_type'] = 2;
                            } else {
                                $students[$s['student_id']]['overall']['grade'] = 0;
                                $students[$s['student_id']]['overall']['grade_letter'] = 'F';
                                $students[$s['student_id']]['overall']['grade_type'] = 1;

                            }
                        }

					}


                    if ($response['status']){
                        foreach($students as $x=>$s){

                            $total_point = 0;
                            $has_grade = false;

                            // LLOGARIT MESATAREN E PONDERUAR                            

                            foreach($s['grades'] as $y=>$g){

                                if ($g['grade']!=null){

                                    $total = ($g['grade'] * (100/$g['scale'])) * ($g['percent']/100);
                                    $students[$x]['grades'][$y]['total_point'] += $total;
                                    $total_point += $total;

                                    $has_grade = true;
                                }
                            }

                            // BËJ KONVERTIMIN e pikëve në notë. PËRDOR EvaluationSystem ;)
                            if ($has_grade && is_null($students[$x]['overall']['grade_letter'])){
                                $students[$x]['overall']['grade'] = $total_point;
                                $students[$x]['overall']['grade_letter'] = $this->point_to_grade($total_point, 'letter', $s['program_type_id'], $semester_id);
                                $students[$x]['overall']['grade_over_four'] = $this->point_to_grade($total_point, 'number', $s['program_type_id'], $semester_id);
                            } else {
                                if ($course['is_thesis']==true && !$has_grade && is_null($students[$x]['overall']['grade_letter'])){
                                    $course['save_button'] = true; // nuk e përdorim më!
                                }
                            }

                        }

                        $response['data']['students'] = $students;
                    }

                    $response['data']['course'] = $course;
                    $response['data']['percent_map'] = $exam_types;
                    $response['data']['translation_map'] = $translation_map;

                } else {
                    $response['status'] = false;
                    $response['mesg'][] = $studentsdata['mesg'];
                }

            } else {

                $response['status'] = false;
                $response['mesg'][] = $examsdata['mesg'];

            }

            return $response;
        }
?>