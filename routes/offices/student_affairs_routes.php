<?php

use App\Services\Beder\AverageCalculator;
use App\Pipelines\FinalTranscriptPipeline;

Route::get('/student/{student_no}/transcript_kalsdjfoiqwjfoiqjwfoskaflj/final/download/{lang}', 'StudentAffairs\TranscriptController@finalTranscript')
    ->where('lang', 'en|sq');;

Route::get('/student/{student_no}/diploma/download', 'StudentAffairs\DiplomaController@download');

Route::get('student/{student_no}/supplement/print/{lang}', function ($student_no, $lang) {
    $student = \App\Models\Student::where('student_no', $student_no)->first();
    if (!$student) dd('Student not found');
    $studyProgramId = $student->studyProgram->id;

    if($student->graduation === null) dd('student is not graduated');
    if( $student->matriculation_register_no === null) dd('matriculation_register_no not in database');

    $hasDiplomaRegister = [5,6,7,8,9,15,16,17,18,19,20,22,26,27,28,30,31,32,33,34,35,36,37,38,39,40,41,42,43];
    if(in_array( $student->studyProgram->program_rel_id, $hasDiplomaRegister ))
    {
        if( $student->graduation->diploma_register_no === null) dd('diploma_register_no not in database');
    }

    $transcript = FinalTranscriptPipeline::run($student);
    $lastSemester = $transcript->get('normal');
    $transferSemester = $transcript->get('transfers');

    $transcriptTotals = AverageCalculator::getTotals($lastSemester, $transferSemester);
    $studentFinalGradeOverten = $transcriptTotals['overall_overten_average'];
    $studentFinalGradeOverfour = $transcriptTotals['overall_overfour_average'];

    App::setLocale($lang == 'sq' ? 'sq_AL' : 'en' );

    $supplementData = \DB::table('diploma_supplement_data')->select('*')->where([
        'study_program_id' => $studyProgramId,
        'language' => $lang,
    ])->first();

    $config = [
        'mode' => 'utf-8',
        'format' => [210, 297],
        'orientation' => 'P',
    ];

    $pdf = \PDF::loadView('student_affairs.supplement.supplement',
        [
            'student' => $student,
            'program' => $lang == 'en' ? \App\Models\StudyProgram::find($studyProgramId)->name_en : \App\Models\StudyProgram::find($studyProgramId)->name ,
            'supplementData' => $supplementData,
            'studentFinalGradeOverten' => $studentFinalGradeOverten,
            'studentFinalGradeOverfour' => $studentFinalGradeOverfour,
            'instanceConfigurator' => function ($mpdf) {
                $mpdf->shrink_tables_to_fit = 0;
            }],
        [],
        $config);

    return $pdf->download("Supplement_$student->student_no.pdf");

    return view('student_affairs.supplement.supplement')
        ->withStudent($student)
        ->withOther(request()->input());
})->where('lang', 'en|sq');


Route::get('extra/{lang}', function ($lang = 'en') {
    $studentIds = [];
    $masterPdf = null;
    foreach($studentIds as $sno){

        $student = \App\Models\Student::where('student_no', $sno)->first();
        if (!$student) dd('Student not found');
        $studyProgramId = $student->studyProgram->id;

        if($student->graduation === null) dd('student is not graduated');
        if( $student->matriculation_register_no === null) dd('matriculation_register_no not in database');

        $hasDiplomaRegister = [5,6,7,8,9,15,16,17,18,19,20,22,26,27,28,30,31,32,33,34,35,36,37,38,39,40,41,42,43];
        if(in_array( $student->studyProgram->program_rel_id, $hasDiplomaRegister ))
        {
            if( $student->graduation->diploma_register_no === null) dd('diploma_register_no not in database');
        }

        $transcript = FinalTranscriptPipeline::run($student);
        $lastSemester = $transcript->get('normal');
        $transferSemester = $transcript->get('transfers');

        $transcriptTotals = AverageCalculator::getTotals($lastSemester, $transferSemester);
        $studentFinalGradeOverten = $transcriptTotals['overall_overten_average'];
        $studentFinalGradeOverfour = $transcriptTotals['overall_overfour_average'];

        App::setLocale($lang == 'sq' ? 'sq_AL' : 'en' );

        $supplementData = \DB::table('diploma_supplement_data')->select('*')->where([
            'study_program_id' => $studyProgramId,
            'language' => $lang,
        ])->first();

        $config = [
            'mode' => 'utf-8',
            'format' => [210, 297],
            'orientation' => 'P',
        ];

        if (is_null($masterPdf)) {
                // Add another page and add HTML from view to this
                $masterPdf = \PDF::loadView('student_affairs.supplement.supplement2',
                    [
                        'student' => $student,
                        'program' => $lang == 'en' ? \App\Models\StudyProgram::find($studyProgramId)->name_en : \App\Models\StudyProgram::find($studyProgramId)->name ,
                        'supplementData' => $supplementData,
                        'studentFinalGradeOverten' => $studentFinalGradeOverten,
                        'studentFinalGradeOverfour' => $studentFinalGradeOverfour,
                        'instanceConfigurator' => function ($mpdf) {
                            $mpdf->shrink_tables_to_fit = 0;
                        }],
                    [],
                    $config);
                continue;
        }

        $masterPdf->mpdf->AddPage();
        $masterPdf->mpdf->WriteHTML((string)view('student_affairs.supplement.supplement2',
            [
                'student' => $student,
                'program' => $lang == 'en' ? \App\Models\StudyProgram::find($studyProgramId)->name_en : \App\Models\StudyProgram::find($studyProgramId)->name ,
                'supplementData' => $supplementData,
                'studentFinalGradeOverten' => $studentFinalGradeOverten,
                'studentFinalGradeOverfour' => $studentFinalGradeOverfour,
                'instanceConfigurator' => function ($mpdf) {
                    $mpdf->shrink_tables_to_fit = 0;
                }])); 

    }

    return $masterPdf->download("Supplement_$student->student_no.pdf");

    return view('student_affairs.supplement.supplement')
        ->withStudent($student)
        ->withOther(request()->input());
});
