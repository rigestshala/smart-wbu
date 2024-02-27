<style>
    .data-frame{
        margin: 0 auto;
        background-image: url('{{ resource_path() . '/images/diploma/frame.png' }}');
        background-size: 100% 100%;
        width: 20cm;
        padding: 4mm 4mm;
    }
    .data-table{
        width: 100%;
        border-collapse: collapse;
        border: 1px solid black;
    }
    .data-table .cell{
        border: 1px solid black;
        padding: 4px;
        font-family: 'libertine';
    }
    
    .date-bottom{
        font-size: 0.55cm;
        text-align: center;
        width: 100%;
    }
    
    .student-name{
        font-size: 1.6cm;
        font-style:italic;
        font-weight: bold;
        text-align: center;
        width: 100%;
        font-family: 'eb-garamond';
    }

    .program-type{
        font-size: 7mm;
        font-style:italic;
        text-align: center;
        width: 100%;
    }

    .text-center{
        text-align: center;
    }
    .text-left{
        text-align: left;
    }
    .text-right{
        text-align: right;
    }

    .separator{
        margin: 0 auto;
        background-image: url('{{ resource_path() . '/images/diploma/bar.png' }}');
        background-size: 100% 100%;
        width: 12cm;
        height: 0.2mm;
    }

    /* .dean,
    .rector {
        text-align: center;
        display: inline-flex;
    } */

    /* .full-name {
        font-size: 0.55cm;
    } */

    .small-separator {
        background-image: url('{{ resource_path() . '/images/diploma/bar.png' }}') !important;
        background-size: 100% 100% !important;
        width: 8cm !important;
        height: 0.2mm !important;
    }

    /* .issue-date {
        font-size: 0.55cm;
        text-align: center;
        display: inline-block;
    } */

    .font-medium{
        font-size: 0.55cm;
        line-height: 0.65cm;
    }

    .student-affairs{
        margin-top: 2mm;
        font-family: libertine;
    }

    .faculty-dean{
        margin-top: 2mm;
        margin-bottom: 2mm;
        font-family: 'eb-garamond';
        font-size: 18px;
        font-weight: bold;
    }
    .university-rector{
        margin-top: 2mm;
        margin-bottom: 2mm;
        font-family: 'eb-garamond';
        font-size: 18px;
        font-weight: bold;
    }
    .dean{
        margin-top: 2mm;
        font-family: 'eb-garamond';
    }
</style>

@inject('universityService', 'App\Services\UniversityService')

<div style="height: 84mm; width: 100%"></div>

<div class="student-name">{{ trim($student->first_name) }} {{ trim($student->father_name) }} {{ trim($student->last_name) }}</div>

<div style="margin-top: 1cm; height: 60mm;">
    <table>
        <tr>
            <td class="text-center font-medium">
                Pas përfundimit me sukses së programit të studimeve të formimit të vazhduar pranë 
                Fakultetit të Shkencave Humane dhe Drejtësisë, i jepet certifikata:
                <div><strong>{{  $programName['alb'] }}</strong></div>
                me të gjitha të drejtat dhe privilegjet që i përkasin.
            </td>
            <td width="4.5cm"></td>
            <td class="text-center font-medium">
                Upon the successful completion of the continuing formation study program at the 
                Faculty of Humanities and Law, has been awarded the certificate of:
                <div><strong>{{ $programName['eng'] }}</strong></div>
                with all the rights and privileges thereunto appertaining.
            </td>
        </tr>
    </table>
</div>

<div style="float: left; width: 120mm; text-align: center;">
    <p class="faculty-dean">Prof. Asoc. Dr. Rahim Ombashi</p>
    {{-- <div class="small-separator" style="margin: auto;"></div>
    <div class="dean">Dekani / Dean</div> --}}
</div>
<div style="float: left; width: 50.1mm; text-align: center; padding-top: 4mm;" class="date-bottom">
    {{  $issueDate }}
</div>
<div style="float: left; width: 120mm; text-align: center;">
    <p class="university-rector">{{ $universityService->getRector()->getfullNameWithTitleAttribute('Prof. Dr.') }}</p>
    {{-- <div class="small-separator" style="margin: auto;"></div>
    <div class="dean">Rektori / Rector</div> --}}
</div>


<pagebreak/>

<div style="height: 2mm;"></div>

<div class="program-type"><b>Certifikatë</b> / Certificate</div>

<div class="program-type"><b>Formim i vazhduar</b> / Continuing formation</div>

<div style="height: 5mm;"></div>

<div class="data-frame">
    <table class="data-table">
        @php
            $diplomaData = [
                'certificate_no' => $student->graduation->graduation_diploma_no,
                'student_name' => "{$student->first_name} {$student->father_name} {$student->last_name}",
                'birthplace_and_birthday' => $student->birthplace_city . ', ' . $student->birthdate->format('d.m.Y'),
                'matriculation_no_in_second_cycle' => $previousEducation->education_type == 'bachelor' ? $previousEducation->matriculation_no : null,
                'diploma_no_in_second_cycle' => $previousEducation->education_type == 'bachelor' ? $previousEducation->diploma_no : null,
                'graduation_date' => $student->graduation->graduation_date->format('d.m.Y'),
                'final_exam_date' => $student->graduation->thesis_defence_date->format('d.m.Y'),
                'form_of_study' => 'full-time',  
                'ects' => $student->studyProgram->ects_total,
                'unique_id' => $uniqueId,
            ];
        @endphp

        @foreach($diplomaData as $key=>$row)
            @if($row == null)
                @continue
            @endif

            @if($key == 'registration_date' && in_array($student->studyProgram->id, [26, 28, 30, 27, 36, 5, 6, 45]))
            @continue
            @endif

            @php
                $sq_title = trans( "psycho_pedagogical_certificate.{$key}", [],  'sq' );
                $sq_value = trans( "psycho_pedagogical_certificate.{$row}", [],  'sq' );

                $en_title = trans( "psycho_pedagogical_certificate.{$key}", [], 'en');
                $en_value = trans( "psycho_pedagogical_certificate.{$row}", [], 'en');
            @endphp

            {{-- @if($key == 'form_of_study' && in_array($student->studyProgram->id, [26, 28, 30, 27, 36, 5, 6])) --}}
            {{-- @php
                $academicYears =  $student->studyProgram->ects_total / 60;
                $sq_title = 'Forma e studimeve dhe kohëzgjatja normale e programit të studimit';
                $sq_value = 'Kohë e plotë' . ' / ' . $academicYears . ' ' . ($academicYears > 1 ? 'Vite Akademike' : 'Vit Akademik');
                $en_title = 'Form of study and regular duration of studies';
                $en_value = 'Full Time' . ' / ' . $academicYears . ' ' . ($academicYears > 1 ? 'Academic Years' : 'Academic Year');
            @endphp --}}

            {{-- @endif --}}

            
            @if($key == 'high_school' && in_array($student->studyProgram->id, [26, 28, 30, 27, 36]))
            @php
                $en_title = 'State Matura ID or Special Register No. of High School';
            @endphp
            @endif

            <tr>
                <td class="cell" colspan="3">
                    <div><strong>{{ $sq_title }}</strong></div>
                    <div>{{ $en_title }}</div>
                </td>
                <td class="cell text-center" style="font-size: 4mm;">
                    @if( $key == 'form_of_study' )
                        <div><strong>{{ $sq_value }}</strong></div>
                        <div>{{ $en_value }}</div>
                    @elseif( $key == 'ects' )
                        <div><strong>{{ $row }} ECTS / Niveli {{ $student->studyProgram->qualification_level }}</strong></div>
                        <div>{{ $row }} ECTS / {{ $student->studyProgram->qualification_level }}<sup>th</sup> Level</div>
                    @else
                        <strong>{{ $row }}</strong>
                    @endif
                </td>
            </tr>
        @endforeach
    </table>
</div>

<div style="height: 2cm;"></div>

<div class="separator"></div>
<div class="text-center student-affairs">University Registrar / Sekretaria Mësimore</div>

<pagefooter
    name="accompanied_by_supplement"
    content-left="This certificate is accompanied by its supplement"
    content-right="Kjo certifikatë shoqërohet nga suplementi i saj"/>

<setpagefooter name="accompanied_by_supplement"/>
