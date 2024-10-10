<head>
  <style>
    @page{
      margin-top: 1.8cm;
      margin-left: 3mm;
      margin-right: 3mm;
      margin-bottom: 3mm;
      font-size: 1mm;
      font-family: hcondensed;
    }
    h1{
      font-size: 6.5mm;
      font-weight: 300;
      text-align: center;
      font-family: hcondensed;
      margin-bottom: 1mm;
    }
    h2{
      font-size: 2.4mm;
    }
    h3{
      font-size: 2.2mm;
    }
    .section{
      float: left;
      width: 50%;
    }
    .field{
      border: 1px solid black;
      padding: 1mm;
      margin-top: 1mm;
    }
    .wide{
      width: 75%;
    }
    table{
      font-size: 2.5mm;
      border-collapse: collapse;
    }
    .with-border {
      border: 2px solid black;
    }
    .right .with-border{
      border-left: none;
    }
  </style>
</head>
  <h1>{{ mb_strtoupper(__('supplement.title')) }}</h1>

  <div class="section left">
    <table>
      @include('print.student_affairs.graduation.supplement.vertical_cell', [
        'title' => __('supplement.1'),
        'rows' => [
          ['num' => '1.1', 'subtitle' => __('supplement.1.1'), 'value' => $student->last_name, 'wide' => true],
          ['num' => '1.2', 'subtitle' => __('supplement.1.2'), 'value' => $student->first_name, 'wide' => true],
          ['num' => '1.3', 'subtitle' => __('supplement.1.3'), 'value' => \App::getLocale() == 'sq' ? \Carbon\Carbon::parse($student->birthdate)->format('d/m/Y') : \Carbon\Carbon::parse($student->birthdate)->format('d.m.Y')],
          ['num' => '1.4', 'subtitle' => __('supplement.1.4'), 'value' => $student->matriculation_number ?: '-'],
        ]])

      @include('print.student_affairs.graduation.supplement.vertical_cell', [
        'title' => __('supplement.2'),
        'rows' => [
          ['num' => '2.1', 'subtitle' => __('supplement.2.1'), 'value' => $program, 'height' => '10mm', 'top' => true],
          ['num' => '2.2', 'subtitle' => __('supplement.2.2'), 'value' => $supplementData->main_qualification_areas ?: '<NOT SPECIFIED>'],
          ['num' => '2.3', 'subtitle' => __('supplement.2.3'), 'value' => __('supplement.institution_and_status',
            ['decisionNumber'=> '57', 'decisionDate' => '16.12.2021'])],
          ['num' => '2.4', 'subtitle' => __('supplement.2.4'), 'value' => __('Kolegji Universitar "Bedër"')],
          ['num' => '2.5', 'subtitle' => __('supplement.2.5'), 'value' => __($supplementData->study_program_language) ?: '<NOT SPECIFIED>'],
        ]])

      @include('print.student_affairs.graduation.supplement.vertical_cell', [
        'title' => __('supplement.3'),
        'rows' => [
          ['num' => '3.1', 'subtitle' => __('supplement.3.1'), 'value' => $supplementData->qualification_level ?: '<NOT SPECIFIED>'],
          ['num' => '3.2', 'subtitle' => __('supplement.3.2'), 'value' => $supplementData->official_study_timespan ?: '<NOT SPECIFIED>'],
          ['num' => '3.3', 'subtitle' => __('supplement.3.3'), 'value' => $supplementData->enrollment_conditions ?: '<NOT SPECIFIED>', 'height' => '24.55mm', 'top' => true],
        ]])
      @include('print.student_affairs.graduation.supplement.vertical_cell', [
        'title' => __('supplement.4'),
        'rows' => [
          ['num' => '4.1', 'subtitle' => __('supplement.4.1'), 'value' => $supplementData->study_type ?: '<NOT SPECIFIED>'],
          ['num' => '4.2', 'subtitle' => __('supplement.4.2'), 'value' => nl2br($supplementData->outcomes) ?: '<NOT SPECIFIED>',
          'height' => '71.25mm', 'top' => true],
          ]])
    </table>

  </div>

  <div class="section right">
    <table>
      @php $evaluation_system = view("student_affairs.evaluation_system")->render(); @endphp

      @php
        $qualification_classification = view("print.student_affairs.graduation.supplement.qualification_classification")
            ->with(compact('studentFinalGradeOverten', 'studentFinalGradeOverfour'))
            ->render();
      @endphp
      @include('print.student_affairs.graduation.supplement.vertical_cell', [
        'rows' => [
              ['num' => '4.3', 'subtitle' => __('supplement.4.3'), 'value' =>
                App::getLocale() == 'sq' ?
                'Transkripti gjendet bashkëngjitur.' : 'The transcript can be found attached.',
              'height' => '5.9mm', 'top' => true],
              ['num' => '4.4', 'subtitle' => __('supplement.4.4'), 'value' => $evaluation_system, 'noField' => true ],
              ['num' => '4.5', 'subtitle' => __('supplement.4.5'), 'value' => $qualification_classification],
            ]])

      @include('print.student_affairs.graduation.supplement.vertical_cell', [
        'title' =>  __('supplement.5'),
        'rows' => [
          ['num' => '5.1', 'subtitle' => __('supplement.5.1'), 'value' => \Str::limit( nl2br($supplementData->further_study_opportunity), 300) ?:
            nl2br('Nuk është specifikuar pika 5.1 në airtable. '),
          'height' => '15mm', 'top' => true],
          ['num' => '5.2', 'subtitle' => __('supplement.5.2'), 'value' => \Str::limit( nl2br($supplementData->ability_to_work), 400) ?:
            nl2br('Nuk është specifikuar pika 5.2 në airtable.'), 'height' => '20mm', 'top' => true],
        ]])

      @php
        $additionalInfo = '<ul>';
        if(App::getLocale() == 'sq')
        {
          $additionalInfo .= "<li>Numri i studentit në regjistrin themeltar: {$student->matriculation_register_no}</li>";
          if($student->graduation->diploma_register_no){
            $additionalInfo .= "<li>Numri i studentit në regjistrin e diplomave: {$student->graduation->diploma_register_no}</li>";
          }
        } else
        {
          $additionalInfo .= "<li>The student's ordinal number in the matriculation register: {$student->matriculation_register_no}</li>";
            if($student->graduation->diploma_register_no){
                $additionalInfo .= "<li>The student's ordinal number in the diploma register: {$student->graduation->diploma_register_no}</li>";
            }
        }
       $additionalInfo .= "</ul>";
      @endphp

      @include('print.student_affairs.graduation.supplement.vertical_cell', [
        'title' =>  __('supplement.6'),
        'rows' => [
          ['num' => '6.1', 'subtitle' => __('supplement.6.1'), 'value' => $additionalInfo],
          ['num' => '6.2', 'subtitle' => __('supplement.6.2'), 'value' => '<ul>
            <li>registrar@beder.edu.al</li>
            <li>https://www.beder.edu.al</li>
            </ul>',
          'height' => '12.25mm',
          'top' => true
        ],
        ]])

      <tr style="border: 2px solid black; border-left: 0; padding: 5px; margin:1mm;">
        <td>
          <table style="margin: 1mm; width: 100%;">
            <tr>
              <td style="padding-bottom: 2mm;"><h2>{{ mb_strtoupper(__('supplement.7')) }}</h2></td>
            </tr>
            <tr style="border: 1px solid black;">
              <td style="padding: 1mm;">
                <strong>7.1</strong>
                {{-- <strong>@lang('supplement.7.1'):</strong>&nbsp;{{ Carbon\Carbon::parse('2024-04-11')->format('d/m/Y') }} --}}
                <strong>@lang('supplement.7.1'):</strong>&nbsp;{{ Carbon\Carbon::now()->format('d/m/Y') }}
              </td>
            </tr>
            <tr style="border: 1px solid black;">
              <td style="width: 40mm; height: 25mm; vertical-align: top; padding: 1mm;">
                <strong>7.2</strong><strong> @lang('supplement.7.2'):</strong></td>
            </tr>
            <tr style="border: 1px solid black;">
              <td style="padding: 3px; width: 5mm; height: 10mm;">
                <strong>7.3</strong>
                <strong>@lang('supplement.7.3'):</strong>&nbsp;{{ App::getLocale() == 'sq' ? 'Përgjegjësit të Zyrës së Sekretarisë Mësimore' : 'Head of Registrar\'s Office' }}
              </td>
            </tr>
            <tr style="border: 1px solid black;">
              <td style="height: 40.85mm; vertical-align: top; padding: 1mm;">
                <strong>7.4</strong>
                <strong>@lang('supplement.7.4'):</strong>
              </td>
            </tr>
          </table>
        </td>
      </tr>
    </table>
  </div>
 <pagebreak />

 <h2>{{ mb_strtoupper(__('supplement.8')) }}</h2>

 <columns column-count="2" vAlign="justify" column-gap="2" />

 <div style="font-size: 2.5mm; text-align: justify;">
   @if(App::getLocale() == 'sq')
     @include('print.student_affairs.graduation.supplement.albanian_education_system_sq')
   @else
     @include('print.student_affairs.graduation.supplement.albanian_education_system_en')
   @endif
 </div>
