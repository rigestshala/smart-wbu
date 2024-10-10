<tr style="padding: 5px; margin: 1mm;">
  <td style="padding: 0; border: 2px solid black;">
    <table style="margin:1mm; padding: 0;">
      <tr>
        <td style="padding-top: 5px; padding-bottom: 5px;" colspan="4"><h2>{{ mb_strtoupper($title) }}</h2></td>
      </tr>
      @foreach($rows as $row)
      <tr>
        @php
          $isWide = isset($row['wide']) && $row['wide'];
        @endphp
        <td style="padding-bottom: 1mm; padding-top: 2mm; width: 5mm;"><strong>{{ $row['num'] }}</strong></td>
        <td style="padding-bottom: 1mm; padding-top: 2mm;" colspan="{{ $isWide ? 1 : 2 }}">{{ $row['subtitle'] }}</td>
        <td style="padding-bottom: 1mm; padding-top: 1mm;" class="{{ $isWide ? 'wide' : '' }}" colspan="{{ $isWide ? 2 : 1 }}">
          <table style="width: 100%; border: 1px solid black;" >
            <tr>
              <td>
                {{ $row['value' ]}}
              </td>
            </tr>
          </table>
          {{-- <div class="field " style>{{ $row['value'] }}</div>
          <span style="border: 1px solid blue; width: 100%; margin: auto;display: inline-block;">{{ $row['value'] }}</span> --}}
        </td>
      </tr>
      @endforeach
    </table>
  </td>
</tr>
