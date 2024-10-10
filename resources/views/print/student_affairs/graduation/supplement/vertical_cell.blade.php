<tr style="">
  <td class="with-border">
    <table style="margin: 1mm;">
      @if(isset($title))
        <tr style="padding: 5px;">
          <td  class="section-cell-title" colspan="2"><h2>{{ mb_strtoupper($title) }}</h2></td>
        </tr>
      @endif
      @foreach($rows as $row)
        @php 
          $hasField = true;
          $isTop = false;
          if(isset($row['noField']) && $row['noField']) $hasField = false;
          if(isset($row['top']) && $row['top']) $isTop = true;
        @endphp
        <tr>
          <td style="padding-bottom: 1mm; padding-top: 2mm; width:5mm;" class="num"><strong>{{ $row['num'] }}</strong></td>
          <td style="padding-bottom: 1mm; padding-top: 2mm; width:100mm; text-align: left; padding-left:0;">{{ $row['subtitle'] }}</td>
        </tr>
        <tr>
          @php $height = isset($row['height']) ? $row['height']  : 'auto'; @endphp
          <td style="width:105mm; vertical-align: {{ $isTop ? 'top' : 'middle' }}; height:{{ $height }};" @if($hasField) class="field" @endif colspan="2">{!! $row['value'] !!}</td>
        </tr>
      @endforeach
    </table>
  </td>
</tr>
