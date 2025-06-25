<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\StudentDiploma;
use Illuminate\Support\Facades\Storage;
use App\Services\Beder\AverageCalculator;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Str;
use PDF;
use DB;


class DiplomaController extends Controller
{
    public function download(Student $student)
    {
        if(!$student){
            die('<h2>Student does not exist!</h2>');
        }

        if (is_null($student->graduation)){
            die('<h2>Student has no graduation data!</h2>');
        }

        if (is_null($student->previousEducation)){
            die('<h2>Previous Education data is missing!</h2>');
        }

        // if(!is_null($student->diploma) ){ //&& DIPLOMA_DISABLE_MULTIPLE_COPIES==true)
        //     die('<h2>The diploma of the student had already been printed before. You cannot print another copy!</h2>');
        // }


        $isHighSchool = $student->studyProgram->type == 'bachelor';
        $previousEducation = $student->previousEducation()
            ->where('education_type', $isHighSchool ? 'high school' : 'bachelor')
            ->orderByDesc('graduation_date')
            ->first();
        // dd($previousEducation);
        $issueDate = \Carbon\Carbon::now()->format('d.m.Y');
        // $issueDate = \Carbon\Carbon::parse('2024-07-09')->format('d.m.Y');
        $uniqueId = $this->getUniqueId( $student->studyProgram->id ) ?: $student->studyProgram->no;
        $programName = $this->getStudyProgramName($student->studyProgram->id);

        $check = [
            'Student Birthplace City' => $student->birthplace_city,
            'Student Birthdate' => $student->birthdate,
            // 'Student Matriculation' => $student->matriculation_number,
            'School Type' => $previousEducation->education_type,
            'Previous Matriculation' => $previousEducation->matriculation_no,
            'Previous Diploma Number' => $previousEducation->diploma_no,
            'Student Registration Date' => $student->reg_date,
            'Study Program ECTS' => $student->studyProgram->ects_total,
            'Graduation Date' => $student->graduation->graduation_date,
            'Thesis Defense Date' => $student->graduation->thesis_defence_date,
        ];

        if ($student->study_program_id !== 45) {
            $check['Student Matriculation'] = $student->matriculation_number;
        }

        // Check
        foreach($check as $key => $c)
        {
            if($c === null) die("<h2>{$key} is missing!</h2>");
        }

        $mpdf = new \Mpdf\Mpdf([
            'fontDir' => [
                resource_path() . '/fonts',
            ],
            'fontdata' => [
                'libertine' => [
                    'R' => '/linux_libertine/LinLibertine_R.ttf',
                    'I' => '/linux_libertine/LinLibertine_I.ttf',
                ],
                'eb-garamond' => [
                    'R' => '/EB_Garamond/static/EBGaramond-Regular.ttf', 
                    'I' => '/EB_Garamond/static/EBGaramond-Italic.ttf', 
                    'B' => '/EB_Garamond/static/EBGaramond-Medium.ttf', 
                    'BI' => '/EB_Garamond/static/EBGaramond-MediumItalic.ttf',
                ],
                'garamond' => [
                    'R' => '/garamond/Garamond_R.ttf', 
                    'I' => '/garamond/Garamond_I.ttf', 
                    'B' => '/garamond/Garamond_B.ttf', 
                    'BI' => '/garamond/garmndmi.ttf', 
                ],
            ],
            'default_font' => 'eb-garamond'
        ]);

        $mpdf->AddPageByArray([
            'orientation' => 'L',
            'sheet-size' => [230.1, 320.1]
        ]);

        $content = view('print.student_affairs.graduation.diploma', [
            'student' => $student,
            'previousEducation' => $previousEducation,
            'issueDate' => $issueDate,
            'uniqueId' => $uniqueId,
            'programName' => $programName,
        ])->render();

        //check if student program is "Psycho-Pedagogical Formation
        if ($student->study_program_id === 45) {
            $content = view('print.student_affairs.graduation.psycho_pedagogical_certificate', [
                'student' => $student,
                'previousEducation' => $previousEducation,
                'issueDate' => $issueDate,
                'uniqueId' => $uniqueId,
                'programName' => $programName,
            ])->render();
        }

        $diplomaData = [
            'student' => $student->toArray(),
            'previousEducation' => $previousEducation->toArray(),
            'issueDate' => $issueDate,
            'uniqueId' => $uniqueId,
            'programName' => $programName
        ];
        
        // Convert the array to JSON
        $diplomaDataJSON = json_encode($diplomaData);  // use json_decode($diplomaDataJSON, true) for decode

        $randomString = Str::random(8);

        $folderPath = 'archive/student_affairs/diploma';

        $fileName = $student->number.'_'.str_replace(' ', '_', Str::of($student->first_name)->lower()).'_'.str_replace(' ', '_', Str::of($student->last_name)->lower()).'_diploma_'.$randomString.'.pdf';
        $filePath = "{$folderPath}/{$fileName}";

        $mpdf->WriteHTML($content);

        $pdfContent = $mpdf->Output('', 'S');

        Storage::put($filePath, $pdfContent);

        StudentDiploma::where('student_id', $student->id)->delete();

        StudentDiploma::create([
            'student_id' => $student->id,
            'print_date' => now(),
            'printed_by' => auth()->user()->id,
            'diploma_data' => $diplomaDataJSON,
            'diploma_no' => $student->graduation->graduation_diploma_no,
            'filename' => $fileName,
            'filepath' => $folderPath
        ]);

        // return  response()->file(
        //     storage_path('app/' . $filePath)
        // );

        return $mpdf->Output($fileName, 'D');
    }


    public function printSupplement($student_no, $lang)
    {
        // Fetch the student by student number
        $student = Student::where('number', $student_no)->first();
        if (!$student) {
            return response()->json(['message' => 'Student not found'], 404);
        }

        $studyProgramId = $student->studyProgram->id;

        // Check if the student has graduated
        if ($student->graduation === null) {
            return response()->json(['message' => 'Student is not graduated'], 400);
        }

        // Check if the matriculation register number is available
        if ($student->matriculation_register_no === null) {
            return response()->json(['message' => 'Matriculation register number not in database'], 400);
        }

        // Check if diploma register number is required
        $hasDiplomaRegister = [5,6,7,8,9,15,16,17,18,19,20,22,26,27,28,30,31,32,33,34,35,36,37,38,39,40,41,42,43];
        if (in_array($student->studyProgram->program_rel_id, $hasDiplomaRegister)) {
            if ($student->graduation->diploma_register_no === null) {
                return response()->json(['message' => 'Diploma register number not in database'], 400);
            }
        }

        // Run transcript pipeline
        $transcript = (new \App\Pipelines\FinalTranscriptPipeline)->run($student);
        $lastSemester = $transcript->get('normal');
        $transferSemester = $transcript->get('transfers');

        // Calculate averages
        $transcriptTotals = AverageCalculator::getTotals($lastSemester, $transferSemester);
        $studentFinalGradeOverten = $transcriptTotals['overall_overten_average'];
        $studentFinalGradeOverfour = $transcriptTotals['overall_overfour_average'];

        // Set language for the PDF
        App::setLocale($lang);

        // Fetch supplement data
        $programLangs = ['Shqip' => 'Albanian', 'Anglisht'=> 'English', 'Turqisht' => 'Turkish'];

        $supplementData = DB::table('diploma_supplement_data')->select('*')->where([
            'study_program_id' => $studyProgramId,
            'language' => $lang,
        ])->first();

        if (App::getLocale() == 'en') {
            // Check if the language exists in the programLangs array
            if (array_key_exists($supplementData->study_program_language, $programLangs)) {
                $supplementData->study_program_language = $programLangs[$supplementData->study_program_language];
            }
        }

        // PDF configuration
        $config = [
            'mode' => 'utf-8',
            'format' => [210, 297], // A4 size in mm
            'orientation' => 'P',   // Portrait
        ];

        // Generate PDF
        $pdf = PDF::loadView('print.student_affairs.graduation.supplement.supplement', [
            'student' => $student,
            'program' => $lang == 'en' ? $student->studyProgram->name_en : $student->studyProgram->name,
            'supplementData' => $supplementData,
            'studentFinalGradeOverten' => $studentFinalGradeOverten,
            'studentFinalGradeOverfour' => $studentFinalGradeOverfour,
            'instanceConfigurator' => function ($mpdf) {
                $mpdf->shrink_tables_to_fit = 0;
            }
        ], [], $config);

        $randomString = Str::random(8);
        $fileName = $student->number.'_'.str_replace(' ', '_', Str::of($student->first_name)->lower()).'_'.str_replace(' ', '_', Str::of($student->last_name)->lower()).'_supplement_'.$randomString.'.pdf';

        // Return PDF download
        // return $pdf->stream();
        return $pdf->download($fileName);
    }


    private function getUniqueId($programId)
    {
        $map = [
            7 => 'BE2226221426', //'Bachelor në Gjuhë dhe Letërsi Angleze'
            4 => 'BE3806221427', //'Bachelor në Drejtësi' 
            15 => 'BE3216221428', //'Bachelor në Shkenca Komunikimi'
            18 => 'BE2216252261', //'Bachelor në Shkenca Islame'
            12 => 'BE1446221430', //'Bachelor në Arsimin Parashkollor dhe Fillor'
            11 => 'BE3116221431', //'Bachelor në Psikologji Këshillimi dhe Pedagogji' 

            16 => 'BE3217221432', //'Master i Shkencave në Shkenca Komunikimi/Profili Gazetari'
            17 => 'BE3427221433', //'Master i Shkencave në Shkenca Komunikimi/Profili Marrëdhënie me Publikun'
            19 => 'BE2217221434', //'Master i Shkencave në Shkenca Themelore Islame'
            20 => 'BE2217221437', //'Master i Shkencave në Shkenca Moderne Islame'
            //6 => 'BE3807221436', // 'Master i Shkencave në Drejtësi/Profili e Drejtë Ndërkombëtare' 
            6 => 'BE3807231780', //'Master i Shkencave në Drejtësi/Profili e Drejtë Ndërkombëtare'
            //5 => 'BE3807221435', // 'Master i Shkencave në Drejtësi/Profili e Drejtë Penale' 
            5 => 'BE3807231779', //'Master i Shkencave në Drejtësi/Profili e Drejtë Penale'
            9 => 'BE2227221438', //'Master i Shkencave në Gjuhë dhe Letërsi Angleze'

            2 => 'BE1457221512', //'Master Profesional në Mësuesi, Gjuhë Angleze për Arsimin e Mesëm'
            26 => 'BE3426221575', //'Bachelor në Marrëdhënie Publike dhe Komunikim Marketingu'
            28 => 'BE4826221576', //'Bachelor në Teknologji Informacioni dhe Komunikimi'
            30 => 'BE3427221577', //'Master Profesional në Komunikim Marketingu'
            33 => 'BE4816252262', //'Bachelor në Informatikë Ekonomike'

            27 => 'BE4816231781', //'Bachelor në Shkenca Kompjuterike'
            36 => 'BE2135231778', //'Program 2-Vjeçar në Multimedia dhe Dizajn Grafik'

            41 => 'BE1457242070', //Master Profesional në Mësuesi, Gjuhë Angleze / Profili Mësues për Arsimin e Mesëm të Lartë
            42 => 'BE1457242071', //Master Profesional në Mësuesi, Gjuhë Angleze / Profili Mësues për Arsimin e Mesëm të Ulët
            31 => 'BE2217242072', //Master i Shkencave në Shkenca Islame
            37 => 'BE2217242073', //Master i Shkencave në Studime Religjioze / Profili Dialogu Ndërfetar
            40 => 'BE2217242074', //Master i Shkencave në Studime Religjioze / Profili Lidershipi Fetar
            39 => 'BE2217242075', //Master i Shkencave në Studime Religjioze / Profili Edukim Fetar
            38 => 'BE4817242076', //Master i Shkencave në Shkenca Kompjuterike
            35 => 'BE4825242077', //Program 2-Vjeçar Programim në Web
            45 => 'BE0007242045', //Formim Psiko-Pedagogjik
            
        ];

        return collect($map)->get($programId);
    }


    private function getStudyProgramName($programId){
        $map = [
            43  => [
                'alb' => '"Bachelor" në "Administrim Biznesi"',
                'eng' => '"Bachelor" in "Business Administration"',
            ],
            23  => [
                'alb' => '"Bachelor" në "Arsim Fillor"',
                'eng' => '"Bachelor" in "Primary Education"',
            ],
            12  => [
                'alb' => '"Bachelor" në "Arsimin Parashkollor dhe Fillor"',
                'eng' => '"Bachelor" in "Preschool and Primary Education"',
            ],
            4   => [
                'alb' => '"Bachelor" në "Drejtësi"',
                'eng' => '"Bachelor" in "Law"',
            ],
            34  => [
                'alb' => '"Bachelor" në "Financë - Kontabilitet"',
                'eng' => '"Bachelor" në "Financë - Kontabilitet"',
            ],
            25  => [
                'alb' => '"Bachelor" në "Gazetari dhe Komunikim"',
                'eng' => '"Bachelor" in "Journalism and Communication"',
            ],
            7   => [
                'alb' => '"Bachelor" në "Gjuhë dhe Letërsi Angleze"',
                'eng' => '"Bachelor" in "English Language and Literature"',
            ],
            1   => [
                'alb' => '"Bachelor" në "Gjuhë dhe Letërsi Turke"',
                'eng' => '"Bachelor" in "Turkish Language and Literature"',
            ],
            33  => [
                'alb' => '“Bachelor” në “Informatikë Ekonomike”',
                'eng' => '“Bachelor” in “Economic Informatics”',
            ],
            26  => [
                'alb' => '"Bachelor" në "Marrëdhënie Publike dhe Komunikim Marketingu"',
                'eng' => '"Bachelor" in "Public Relations and Marketing Communications"',
            ],
            24  => [
                'alb' => '"Bachelor" në "Mësuesi në Arsim Parashkollor"',
                'eng' => '"Bachelor" in "Preschool Teacher Education"',
            ],
            11  => [
                'alb' => '"Bachelor" në "Psikologji Këshillimi dhe Pedagogji"',
                'eng' => '"Bachelor" in "Counseling Psychology and Pedagogy"',
            ],
            18  => [
                'alb' => '"Bachelor" në "Shkenca Islame"',
                'eng' => '"Bachelor" in "Islamic Sciences"',
            ],
            27  => [
                'alb' => '"Bachelor" në "Shkenca Kompjuterike"',
                'eng' => '"Bachelor" in "Computer Sciences"',
            ],
            15  => [
                'alb' => '"Bachelor" në "Shkenca Komunikimi"',
                'eng' => '"Bachelor" in "Communication Sciences"',
            ],
            28  => [
                'alb' => '"Bachelor" në "Teknologji Informacioni dhe Komunikimi"',
                'eng' => '"Bachelor" in "Information Technology and Communication"',
            ],
            6   => [
                'alb' => '"Master i Shkencave" në "Drejtësi", profili: "E Drejtë Ndërkombëtare"',
                'eng' => '"Master of Science" in "Law" with a concentration in "International Law"',
            ],
            5   => [
                'alb' => '"Master i Shkencave" në "Drejtësi", profili: "E Drejtë Penale"',
                'eng' => '"Master of Science" in "Law" with a concentration in "Criminal Law"',
            ],
            9   => [
                'alb' => '"Master i Shkencave" në "Gjuhë dhe Letërsi Angleze"',
                'eng' => '"Master of Science" in "English Language and Literature"',
            ],
            3   => [
                'alb' => '"Master i Shkencave" në "Gjuhë dhe Letërsi Turke"',
                'eng' => '"Master of Science" in "Turkish Language and Literature"',
            ],
            13  => [
                'alb' => '"Master i Shkencave" në "Psikologji Këshillimi dhe Pedagogji"',
                'eng' => '"Master of Sciences" in "Counseling Psychology and Pedagogy"',
            ],
            31  => [
                'alb' => '“Master i Shkencave” në “Shkenca Islame”',
                'eng' => '“Master of Science” in “Islamic Sciences”',
            ],
            38  => [
                'alb' => '“Master i Shkencave” në “Shkenca Kompjuterike”',
                'eng' => '“Master of Science” in “Computer Sciences”',
            ],
            16  => [
                'alb' => '"Master i Shkencave" në "Shkenca Komunikimi", profili: "Gazetari"',
                'eng' => '"Master of Science" in "Communication Sciences" with a concentration in "Journalism"',
            ],
            17  => [
                'alb' => '"Master i Shkencave" në "Shkenca Komunikimi", profili: "Marrëdhënie me Publikun"',
                'eng' => '"Master of Science" in "Communication Sciences" with a concentration in "Public Relations"',
            ],
            20  => [
                'alb' => '“Master i Shkencave” në “Shkenca Moderne Islame”',
                'eng' => '“Master of Science” in “Modern Islamic Sciences”',
            ],
            19  => [
                'alb' => '“Master i Shkencave” në “Shkenca Themelore Islame”',
                'eng' => '“Master of Science” in “Basic Islamic Sciences”',
            ],
            37  => [
                'alb' => '“Master i Shkencave” në “Studime Religjioze”, profili: “Dialogu Ndërfetar”',
                'eng' => '“Master of Science” in “Religious Studies” with a concentration in “Interfaith Dialogue”',
            ],
            39  => [
                'alb' => '“Master i Shkencave” në “Studime Religjioze”, profili: “Edukim Fetar”',
                'eng' => '“Master of Science” in “Religious Studies” with a concentration in “Religious Education”',
            ],
            40  => [
                'alb' => '“Master i Shkencave” në “Studime Religjioze”, profili: “Lidershipi Fetar”',
                'eng' => '“Master of Science” in “Religious Studies” with a concentration in “Religious Leadership”',
            ],
            30  => [
                'alb' => '"Master Profesional" në "Komunikim Marketingu"',
                'eng' => '"Professional Master" in "Marketing Communication"',
            ],
            29  => [
                'alb' => '"Master Profesional" në "Mësuesi Arsim Fillor"',
                'eng' => '"Professional Master" in "Primary Teacher Education"',
            ],
            8   => [
                'alb' => '"Master Profesional" në "Mësuesi, Gjuhë Angleze për Arsimin e Mesëm"',
                'eng' => '"Professional Master" in "English Teaching for High Schools"',
            ],
            41  => [
                'alb' => '“Master Profesional” në “Mësuesi, Gjuhë Angleze”, profili: “Mësues për Arsimin e Mesëm të Lartë”',
                'eng' => '“Professional Master” in “English Language Teaching” with a concentration in “Teacher for Upper Secondary Education”',
            ],
            42  => [
                'alb' => '“Master Profesional” në “Mësuesi, Gjuhë Angleze” profili: “Mësues për Arsimin e Mesëm të Ulët”',
                'eng' => '“Professional Master” in “English Language Teaching” with a concentration in “Teacher for Lower Secondary Education”',
            ],
            2   => [
                'alb' => '"Master Profesional" në "Mësuesi, Gjuhë Turke për Arsimin e Mesëm',
                'eng' => '"Master of Profesional Studies in Teaching: Turkish Language for High Schools',
            ],
            32  => [
                'alb' => '"Master Profesional" në "Teknologji Informacioni në Edukim"',
                'eng' => '"Professional Master" in "Information Technology in Education"',
            ],
            36  => [
                'alb' => '"Program 2-Vjeçar" në "Multimedia dhe Dizajn Grafik"',
                'eng' => '"Professional Program" in "Multimedia and Graphic Design"',
            ],
            35  => [
                'alb' => '"Diplomë Profesionale" në "Programim në Web"',
                'eng' => '"Professional Degree" in "Web Development"',
            ],
            45  => [
                'alb' => '“Formim Psiko - Pedagogjik”',
                'eng' => '“Psycho - Pedagogical Formation”',
            ],
        ];

        return collect($map)->get($programId);
    }
}
