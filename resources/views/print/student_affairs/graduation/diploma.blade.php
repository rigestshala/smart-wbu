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
        margin-top: 10mm;
        /* text-align: center;
        width: 100%; */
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

    .font-medium{
        font-size: 0.55cm;
        line-height: 0.65cm;
    }

    .student-affairs{
        margin-top: 2mm;
        font-family: libertine;
    }
</style>

@inject('universityService', 'App\Services\UniversityService')

<div style="height: 84mm; width: 100%"></div>

<div class="student-name">{{ trim($student->first_name) }} {{ trim($student->father_name) }} {{ trim($student->last_name) }}</div>

<div style="margin-top: 1cm; height: 60mm;">
    <table>
        <tr>
            <td class="text-center font-medium">Pas përfundimit me sukses së programit të studimeve {{ in_array($student->studyProgram->id, [35, 36]) ? 'profesionale 2-vjeçare' : 'të ciklit ' . ($student->studyProgram->type == 'master' ? 'të dytë' : 'të parë') }} pranë {{ str_replace("Fakulteti i", "Fakultetit të", $student->studyProgram->department->faculty->name) }}, i jepet diploma:
                <div><strong>{{  $programName['alb'] }}</strong></div>
                me të gjitha të drejtat dhe privilegjet që i përkasin.
            </td>
            <td width="4.5cm"></td>
            <td class="text-center font-medium">Upon the successful completion of the {{ in_array($student->studyProgram->id, [35, 36]) ? '2-years professional' : ($student->studyProgram->type == 'master' ? 'second cycle' : 'first cycle') }} study program at the {{$student->studyProgram->department->faculty->name_en}},
                has been awarded the degree of:
                <div><strong>{{ $programName['eng'] }}</strong></div>
                with all the rights and privileges thereunto appertaining.
            </td>
        </tr>
    </table>
</div>

<div style="float: left; width: 120mm;text-align: center;">
    @if ($student->studyProgram->department->faculty_id === 1)
        <p class="font-medium" style="margin-top: 8.5mm; padding-right: 6.5mm">Prof. Asoc. Dr. Rahim Ombashi</p> 
    @else
        <p class="font-medium" style="margin-top: 8.5mm; padding-right: 6mm">Prof. Asoc. Dr. Tidita Abdurrahmani</p> 
    @endif
</div>
<div style="float: left; width: 50.1mm; text-align: center;">
    <p class="date-bottom">{{  $issueDate }}</p> 
</div>
<div style="float: left; width: 120mm;text-align: center;">
    <p class="font-medium" style="margin-top: 8.5mm">{{ $universityService->getRector()->getfullNameWithTitleAttribute('Prof. Dr.') }}</h3>
</div>


<pagebreak/>

<div style="height: 2mm;"></div>

@if($student->studyProgram->type == 'bachelor')
    @if(in_array($student->studyProgram->id, [35, 36]))
        <div class="program-type"><b>Programi profesional 2-vjeçar</b> / 2-years Professional Program</div>
    @else
        <div class="program-type"><b>Programi Bachelor</b> / Bachelor Program</div>
    @endif
@elseif($student->studyProgram->type == 'master')
    <div class="program-type"><b>Programi Master</b> / Master Program</div>
@endif

<div style="height: 5mm;"></div>

<div class="data-frame">
    <table class="data-table">
        @php
            $excludedProgramIds = [5, 6, 18, 26, 27, 28, 30, 31, 33, 35, 36, 37, 38, 39, 40, 41, 42];
            $diplomaData = [
                'diploma_no' => $student->graduation->graduation_diploma_no,
                'student_name' => "{$student->first_name} {$student->father_name} {$student->last_name}",
                'birthplace_and_birthday' => $student->birthplace_city . ', ' . $student->birthdate->format('d.m.Y'),
                'matriculation_no' => $student->matriculation_number,
                'high_school' => $previousEducation->education_type == 'high school' ? $previousEducation->matriculation_no : null,
                'bachelor_matriculation' => $previousEducation->education_type == 'bachelor' ? $previousEducation->matriculation_no : null,
                'bachelor_diploma_no' => $previousEducation->education_type == 'bachelor' ? $previousEducation->diploma_no : null,
                'registration_date' => !in_array($student->study_program_id, $excludedProgramIds) ? $student->reg_date->format('d.m.Y') : null,
                'graduation_date' => $student->graduation->graduation_date->format('d.m.Y'),
                'thesis_defense_date' => $student->graduation->thesis_defence_date->format('d.m.Y'),
                'form_of_study' => 'full-time',  
                'ects' => $student->studyProgram->ects_total,
                'unique_id' => $uniqueId,
            ];
        @endphp

        @foreach($diplomaData as $key=>$row)
            @if($row == null)
                @continue
            @endif

            {{-- @if($key == 'registration_date')
                @continue
            @endif --}}

            @php
                $sq_title = trans( "diploma.{$key}", [],  'sq' );
                $sq_value = trans( "diploma.{$row}", [],  'sq' );

                $en_title = trans( "diploma.{$key}", [], 'en');
                $en_value = trans( "diploma.{$row}", [], 'en');
            @endphp

            @if($key == 'form_of_study')
                @php
                    $excludedProgramIds = [5, 6, 18, 26, 27, 28, 30, 31, 33, 35, 36, 37, 38, 39, 40, 41, 42];
                    $academicYears =  $student->studyProgram->ects_total / 60;
                    if (in_array($student->study_program_id, $excludedProgramIds) ) {
                        $sq_title = 'Forma e studimeve dhe kohëzgjatja normale e programit të studimit';
                        $sq_value = 'Kohë e plotë' . ' / ' . $academicYears . ' ' . ($academicYears > 1 ? 'Vite Akademike' : 'Vit Akademik');
                        $en_title = 'Form of study and regular duration of studies';
                        $en_value = 'Full Time' . ' / ' . $academicYears . ' ' . ($academicYears > 1 ? 'Academic Years' : 'Academic Year');
                    }else {
                        $sq_title = 'Forma e studimeve';
                        $sq_value = 'Kohë e plotë';
                        $en_title = 'Form of study';
                        $en_value = 'Full Time';
                    }
                @endphp
            @endif

                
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
    content-left="{{ trans("diploma.accompanied_by_supplement", [], 'en')}}"
    content-right="{{ trans("diploma.accompanied_by_supplement", [], 'sq')}}"/>

<setpagefooter name="accompanied_by_supplement"/>
