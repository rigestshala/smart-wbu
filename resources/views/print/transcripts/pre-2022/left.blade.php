
<div class="info">
  <table border="0" cellspacing="0" cellpadding="0" width="100%" style="font-size:10pt;color:#231f20;" >
      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Name</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ $student['name'] }} {{ $student['surname'] }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Student ID</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ $student['student_no'] }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Matricul. No</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ $student['matricullation_no'] }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Birth Date</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ date('d.m.Y', strtotime($student['birthdate'])) }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Enroll. Date</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ date('d.m.Y', strtotime($student['registration_date'])) }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Level</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ ($student['program_type_id']==1)?'First Cycle':'Second Cycle' }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Program</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ $student['program_name'] }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Department</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ $student['department_name'] }}</td>
      </tr>

      @if ($student['program_type_id']==1):
      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Minor</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">-</td>
      </tr>

      @else

      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Concentration</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">-</td>
      </tr>

      @endif

      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Status</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ $student['status'] }}</td>
      </tr>

      <tr>
          <td align="left" valign="top" style="width:19mm;font-weight:bold;">Grad. Date</td>
          <td valign="top" style="width:0.3mm;font-weight:bold;">:</td>
          <td style="padding-left:0.9mm;">{{ $student['graduation_date'] }}</td>
      </tr>
  </table>
</div>
<div class="qr">
</div>
<div class="qrkey">{{ $key }}</div>
<div class="signature">Bismiljana Demaj {{-- $user_fullname --}}</div>
<div class="signature2">Head of Registrar's Office</div>
