<style>
  @page{
    margin-top: 3cm;
    margin-bottom: 2mm;
    margin-left: 5mm;
    margin-right: 5mm;
    font-family: Helvetica;
  }
  h1{
    font-family: Helvetica;
    font-size: 4.5mm;
    margin-top: 0;
    margin-bottom: 1mm;
  }
  h2{
    font-family: Helvetica;
    font-size: 2.6mm;
    margin-top: 2mm;
    margin-bottom: 1mm;
    text-transform: uppercase;
  }
  p{
    font-family: Helvetica;
    font-size: 2.4mm;
    text-align: justify;
    padding: 0;
    margin: 0;
    margin-bottom: 2mm;
  }
  .font-bold{
    font-weight: bold;
  }
  .text-center{
    text-align: center;
  }
  .text-left{
    text-align: left;
  }
</style>

<h1 class="text-center font-bold">TRANSCRIPT KEY</h1>

<columns column-count="2" vAlign="justify" column-gap="4">

<h2>Licensing And Accreditation</h2>
<p>
  University College &quot;Bedër&quot; is licensed by the decision of the Council of
   Ministers of Albania,Nr.286 dated 06.04.2011 and it is institutionally 
   accredited by order of the Minister of Education no. 223, dated 04.06.2013.

</p>

<h2>Academic Calendar</h2>
<p>University College &quot;Bedër&quot; operates on a semester calendar. This record
  reflects coursework under the semester system divided into two terms: Fall 
  and Spring, each consisting of fourteen weeks of instruction, one week for the
   midterm exams and one week of final exams. The resit exams is offered 
   optionally, where appropriate / necessary, under the conditions laid down by 
   the University College Senate.
</p>

<h2>Course Numbers</h2>
<p>Course numbers indicate the student levels for which the courses are primarily intended.<br>
  100-199 Courses primarily for Undergraduate - Freshman<br>
  200-299 Courses primarily for Undergraduate - Junior<br>
  300-399 Courses primarily for Undergraduate - Senior<br>
  400-599 Courses primarily for Graduate - Master's<br>
</p>

<columnbreak />

<h2>Credit and ECTS</h2>
<p>
  Course credit is designated as semester hours. One credit is the equivalent of 
  one lecture period or two laboratory periods per week throughout the semester. 
  ECTS credit is designated as semester workload. Based on the Bologna Charter 
  one ECTS is equivalent to twenty-five hours workload per week throughout the 
  semester.<br><br>
  At the end of each term listed on the produced transcript seven numerical totals 
  are indicated. Reading from left to right: Credits Attempted – Credits Completed – 
  ECTS Attempted – ECTS Completed – Grade Point Average based on Albanian 
  System – Grade Points Average.
</p>

<h2>Period of Study</h2>

@if($progType == 'bachelor')
<p>The first cycle study programs (Bachelor), are organized in not less than 180 ECTS credits, normal duration of three academic years.</p>
@elseif($progType == 'bachelor_pro')
<p>Programs with professional nature (short cycle), are offered with 60 or 120 ECTS credits, respectively with 1- or 2-years duration.</p>
@elseif($progType == 'master_sci')
<p>The Master of Science study programs are organized in not less than 120 ECTS credits, normal duration of 2 academic years.</p>
@elseif($progType == 'master_pro')
<p> The Professional Master study programs are organized in not less than 60 or 120 ECTS credits, normal duration of 1 or 2 academic years.</p>
@elseif($progType == 'integrated')
<p>The second cycle integrated study programs are offered with 300 or 360 ECTS credits, normal duration of studies of 5 and 6 academic years.</p>
@endif

<columns column-count="2" vAlign="justify" column-gap="4">

<h2>Grading System</h2>
<p>The grading system consists of grades from 1 to 10.</p>

<h2>Grade Point Average (GPA)</h2>
<p>The GPA is determined by dividing the total University College &quot;Bedër&quot; grade points by the total credit
  hours attempted in the specific semester. Hours attempted refers to the total credit hours for all courses in 
  the specific semester in which the student earns the grades from A to F, NA and I listed below.</p>

<h2>Cumulative Grade Point Average (CGPA)</h2>
<p>CGPA is determined by dividing the total University College &quot;Bedër&quot; grade points by the 
  total credit hours attempted. Hours attempted refers to the total credit hours for all courses in 
  which the student earns the grades from A to F, NA and I listed below.<br>
<strong>I - Incomplete:</strong> Calculated as (F). Student failed to complete the requirements of a course.<br>
<strong>NA - Not Attended:</strong> Calculated as (F). Student have failed to fulfill the requirements of attending a course or course applications.</p>

<h2>Credit Only - Included In Credits Earned But Not Calculated In GPA</h2>
<p>
  <strong>S- Satisfactory:</strong> The (S) grade is given to students who pass credit-only courses not included in the GPA.<br>
  <strong>T- Transfer:</strong> The (T) grade is given to transferred or exchange courses.<br>
  <strong>U- unsatisfactory:</strong> The (U) grade is given to students who fail credit-only courses not included in the GPA.<br>
</p>

<h2>No Credit - Not Included In Credit Earned And Not Calculated In GPA</h2>
<p>
  <strong>EX- Exempt:</strong> The (EX) grade is given to students who have passed the exemption, to indicate 
  equivalence with respect to previously taken courses. Such courses are not included in credit earned and not 
  calculated in GPA.<br>
  <strong>NI- Not Included:</strong> The (NI) grade is given with respect to non-credit courses taken within 
  the academic program(s) the student is enrolled at. This grade is indicated on the student's transcript along 
  with the grade letters the student has received from the relevant course. Courses in which students have scored (NI) cannot be repeated.<br>
  <strong>P- Progressive:</strong> Satisfactory Progress. An interim grade for course work requiring two semesters or more.<br>
</p>

<h2>Repeating A Course</h2>
<p>
  Students receiving D- and F in a course must repeat that course the very next semester it is offered. 
  To improve their GPA, students are allowed to repeat courses which they have previously taken. 
  In both the cases the repeated grade is accompanied by (R) marking, whereas the old grade is still shown in the previous semester. 
  If the course selected to be repeated is an elective or has been cancelled, students may take an equivalent course approved by 
  their Department. Credits and grade points of the most recent enrollment for a repeated course are considered in the computation of 
  the Cumulative Grade Point Average.
</p>

<h2>Additional Exams</h2>
<p>The students may attempt to improve their exam grades. This can be done only once and not for more than three exams.</p>

<columnbreak />

<div>&nbsp;</div>

<h2>Grades Calculated In GPA</h2>
@include("student_affairs.evaluation_system")

<h2>Qualification Classification</h2>

<table style="border: 1px solid black; border-collapse: collapse; font-size: 9px; float: none; margin: 0 auto; width: 100%;">
  <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px;">
    <th class="text-left" style="width: 30mm; padding: 1mm;">High Honours</th>
    <td>: 10</td>
  </tr>
  <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
    <th class="text-left" style="width: 30mm; padding: 1mm;">Honours</th>
    <td>: 9.5 - 9.9</td>
  </tr>
  <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
    <th class="text-left" style="width: 30mm; padding: 1mm;">Very Good</th>
    <td>: 8 - 9.4</td>
  </tr>
  <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
    <th class="text-left" style="width: 30mm; padding: 1mm;">Good</th>
    <td>: 7 - 7.9</td>
  </tr>
  <tr style="border-style:solid; border-color: #aaa; border-top: 1px;">
    <th class="text-left" style="width: 30mm; padding: 1mm;">Satisfactory</th>
    <td>: below 7</td>
  </tr>
</table>

<h2>Abbreviations</h2>
<table style="font-size: 9px; border: 1px solid black; width: 100%; border-collapse: collapse;">
  <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px;">
    <th style="text-align: left; padding: 1mm;">Sem. </td><td>: Semester</td>
    <th style="text-align: left; padding: 1mm; border-left: 1px solid #aaa;">Cum. </td><td>: Attempted</td>
  </tr>
  <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
    <th style="text-align: left; padding: 1mm;">Cr. Att. </td><td>: Credits Attempted</td>
    <th style="text-align: left; padding: 1mm; border-left: 1px solid #aaa;">Cr. Comp. </td><td>: Credits Completed</td>
  </tr>
  <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
    <th style="text-align: left; padding: 1mm;">ECTS Att. </td><td>: ECTS Attempted</td>
    <th style="text-align: left; padding: 1mm; border-left: 1px solid #aaa;">ECTS Comp. </td><td>: ECTS Completed</td>
  </tr>
  <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
    <th style="text-align: left; padding: 1mm;">GPA </td><td>: Grade Point Average</td>
    <th style="text-align: left; padding: 1mm; border-left: 1px solid #aaa;">CGPA </td><td>: Cumulative Grade Point Average</td>
  </tr>
  <tr style="border-style:solid; border-color: #aaa; border-top: 1px;">
    <th style="text-align: left; padding: 1mm;">MES </td><td>: Grade Point Average based on Albanian System</td>
    <th style="text-align: left; padding: 1mm; border-left: 1px solid #aaa;">MES Pr. </td><td>: Cumulative Grade Point Average based on Albanian System</td>
  </tr>
</table>

<div>&nbsp;</div>


<h2>Official Transcript Security Validation</h2>
<p>This official transcript is printed on colored paper and does not require a raised seal. 
  The blue inked signature of the head of registrar’s office is imposed over the
  official University College &quot;Bedër&quot; seal. Facsimiles and photocopies are unofficial.
  In order to validate the authenticity and the status of the transcript, please scan the QR code on the
  front page or visit the Transcript Validation Service web page at https://bis.beder.edu.al/validate. 
  If you need further assistance please call +355 4 24 19 200.</p>
  