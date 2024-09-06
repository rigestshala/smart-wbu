@php
  $evaluationSystem = config('evaluation.beder.current.bachelor.proposal2.normal')
@endphp

<table style="border-collapse: collapse; font-size: 9px; float: none; margin: 0 auto; width: 100%;">
  <thead>
    <tr>
      <th style="width: 30mm; border: 1px solid black; padding: 5px;">@lang('evaluation.overten')</th>
      <th style="width: 20mm; border: 1px solid black; padding: 5px;">@lang('evaluation.description')</th>
      <th style="width: 20mm; border: 1px solid black; padding: 5px;">@lang('evaluation.points')</th>
      <th style="width: 10mm; border: 1px solid black; padding: 5px;">@lang('evaluation.letter')</th>
      <th style="width: 20mm; border: 1px solid black; padding: 5px;">@lang('evaluation.overfour')</th>
    </tr>
  </thead>
  <tbody>
    @php
      $overten_same_below = 0;
      $description_same_below = 0;
      $description_lang = App::getLocale() == 'sq' ? '' : '_en'
    @endphp
    @foreach($evaluationSystem as $key=>$grade)
  
      @php
        // resolve rowspans
        $overten_same_above = $overten_same_below > 0;
        $description_same_above = $description_same_below > 0;

        $overten_same_below = 0;
        $description_same_below = 0;

        $joinRows = false;
        if($joinRows)
        {
          $tmpKey = $key;
          while($tmpKey + 1 < count($evaluationSystem) && $evaluationSystem[$tmpKey++])
          {
            if($grade['overten'] == $evaluationSystem[$tmpKey++]['overten'])
            {
              $overten_same_below += 1;
            }else
            {
              break;
            }
          }
          $tmpKey = $key;
          while($tmpKey + 1 < count($evaluationSystem) && $evaluationSystem[$tmpKey++])
          {
            if($grade["description$description_lang"] == $evaluationSystem[$tmpKey++]["description$description_lang"])
            {
              $description_same_below += 1;
            }else
            {
              break;
            }
          }
        }
      @endphp
    
      <tr>
        @if(!$overten_same_above)
        <td style="padding: 3px; text-align: center; border: 1px solid black; vertical-align: middle; text-align: center;"
          rowspan="{{ $overten_same_below + 1 }}">{{ $grade['overten'] }}</td>

        @endif
        @if(!$description_same_above)
        <td style="padding: 3px; text-align: center; border: 1px solid black; vertical-align: middle; text-align: center;"
          rowspan="{{ $description_same_below + 1 }}">{{ $grade["description$description_lang"] }}</td>
        @endif
        <td style="padding: 3px; text-align: center; border: 1px solid black; vertical-align: middle; text-align: center;">
          {{ $grade['min_point'] }} - {{ floor($grade['max_point']) }}</td>
        <td style="padding: 3px; text-align: left; border: 1px solid black; padding-left: 4.5mm;">
          {{ $grade['letter'] }}</td>
        <td style="padding: 3px; text-align: center; border: 1px solid black; vertical-align: middle; text-align: center;">
          {{ number_format($grade['overfour'], $grade['overfour'] == 0?0:2) }}</td>
      </tr>
    @endforeach
  </tbody>
</table>