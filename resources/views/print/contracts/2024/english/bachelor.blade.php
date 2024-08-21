<html>

<head>
  <meta charset=utf-8 />
<style type="text/css">
p {
    font-size: 10pt;
    text-align: justify;
    margin: 10px;
    padding: 0px;
}

ol,
li {
    font-size: 10pt;
    text-align: justify;
}

h1 {
    font-size: 15px;
    margin-bottom: 1pt;
    padding-bottom: 10px;
}

h2 {
    font-size: 13px;
    margin-bottom: 0pt;
    text-align: center;
    margin-top: 0;
}

h4 {
    font-size: 13px;
    margin-bottom: 1pt;
    padding-bottom: 10px;
    text-align: center;
}

h3 {
    font-size: 12px;
    margin-bottom: 0.5pt;
    padding-bottom: 0;
    margin-top: 0pt;
}

div.head {
    margin-bottom: 30pt;
}

div.head .left {
    width: 50%;
    float: left;
}

div.head .right {
    width: 48%;
    float: right;
    text-align: right;
}

.container {
    width: 100%;
    margin: 0 auto;
    /* margin-top: 4rem;
    padding-top: 4rem; */
    /*padding:0 60px;*/
}

table {
    border-width: 0px;
    border-spacing: 0px;
    border-style: none;
    border-collapse: collapse;
}

table th {
    border-width: 0px;
    padding: 5px;
    border-style: solid;
}

table td {
    border-width: 0px;
    padding: 5px;
    border-style: solid;
}

table.info {
    border-collapse: collapse;
    width: 60%;
    margin: 0 0;
    color: #000;
    margin-bottom: 2em;
    font-size: 12px;
}

table.info td {
    border: 1px solid #444;
    padding: 3px;
}

table.info th {
    border: 1px solid #444;
    text-align: left;
    padding: 4px;
}

div.sign {
    font-size: 12px;
    margin-top: 60px;
}

div.sign strong {
    font-size: 12px;
    margin-bottom: 20px;
}

strong {
    font-size: 12px;
    font-weight: bold;
    border-bottom: 1px dotted #333;
}
@page {
    margin-top: 4.5rem;
    margin-bottom: 7.5rem;
    footer: footer;
}
@page :first{
    margin-top: 10rem;
}
</style>
</head>

<body>
  <div class="container">

    <htmlpagefooter name="footer">
        <div style="color:#555; font-size:10px;">BU-CON-008-003-AL Pub. Date: 01/10/2012 Upd: 03</div>
        <div align="right">{PAGENO} / {nbpg}</div>
    </htmlpagefooter>
    
    <setpagefooter name="footer"/>

    <h2>STUDY CONTRACT</h2>


    <p>Today, on this date, <strong>{{ $student->reg_date->format('d.m.Y') }}</strong>, this two-party study contract is concluded between:</p>

    <p>Bedër University College, administered by the Hafiz Ali Korça Foundation, with a tax identification number L72003451N, 
      approved by DCM no. 286, dated 06.04.2011 (amended), represented by Ms. Ornela KOLA, the administrator of 
      Bedër University College or the authorized person, Ms. Bismiljana Demaj (with ID no. J65314101D), per letter with 
      prot. no. 222, dated 23.08.2023, having full legal capacity and authority to act, hereinafter referred to as the University College;</p>

    <p>and</p>

    <p>
        Mr./Ms. <strong>{{ $student->fullname}}</strong>, son/daughter of <strong>{{ $student->father_name }}</strong>, 
        born on <strong>{{ $student->birthdate->format('d.m.Y') }}</strong> in <strong>{{ $student->birthplace_city }} - {{ $student->birthplaceCountry->name ? $student->birthplaceCountry->name : $student->birthplaceCountry->name_sh }}</strong>, 
        residing in <strong>{{ $student->address_city }} - {{ $student->addressCountry->name ? $student->addressCountry->name : $student->addressCountry->name_sh }}</strong>, 
        with <strong>{{ $student->nationality->nationality }}</strong> citizenship, 
        identified by ID no. <strong>{{ $student->id_personal_number }}</strong>, having full legal capacity and authority to act, hereinafter referred to as <em>the Student</em>.
    </p>

    <p>
      The Student has acquired the right to start studies at level {{ $student->studyProgram->qualification_level }} according to the Albanian Qualifications Framework (AQF) 
      at the <strong>{{ $student->studyProgram->department->faculty->name_en }} </strong> in the <strong>{{ $student->studyProgram->name_en }}</strong>.
    </p>

    <h2>Article 1 / Basis of the contract</h2>

    <p>This contract is based on Law No. 7850, dated 29.07.1994 "Civil Code of the Republic of Albania" (amended), 
      Law No. 80/2015 "On Higher Education and Scientific Research in Higher Education Institutions in the Republic of Albania," 
      the license granted by DCM no. 286, dated 06.04.2011 (amended), in the legal and sub-legal provisions related to 
      private higher education in the Republic of Albania, as well as in the statute approved by the Ministry of 
      Education and Sports (MES) and the internal regulations of Bedër University College.</p>

    <h2>Article 2 / Object of the contract</h2>

    <p>High-quality development of educational programs approved by MES, creating all the necessary conditions for 
      the application of higher education programs and their benefits by the Student.</p>

    <h2>Article 3 / Registration documents</h2>

    <p>The Student is required to submit all the required documents to Bedër University College during the study period.<br>
      The registration documents are specified in Annex 1, attached to this contract (List of Documents).</p>

    <h2>Article 4 / Contract period</h2>

    <p>This contract is for the academic year <strong>2024-2025</strong> and has a normal duration of 
      {{ (strpos($student->studyProgram->name, 'Program 2-Vjeçar') !== false || strpos($student->studyProgram->name, 'Profili Mësues') !== false) ? '2 (two)' : ((strpos($student->studyProgram->name, 'Integruar')!==false) ? '5 (five)' : '3 (three)') }} academic years. 
      If the student does not complete the studies within the normal study duration, this contract will 
      be silently extended by the parties for each additional academic year, and the fees specified 
      in Annex 4, attached to the contract, will apply.
    </p>

    <p>This contract comes into force at the moment of signing by the parties and ends with the graduation of the student or when one of 
      the cases specified in Article 9 occurs. The payment methods and deadlines are based on the conditions specified by 
      the Board of Administration of Bedër University College.</p>

    <h2>Article 5 / Duration of studies</h2>

      <p>
          <strong>5.1</strong> 
          The study program has a normal duration of 
          {{ (strpos($student->studyProgram->name, 'Program 2-Vjeçar') !== false || strpos($student->studyProgram->name, 'Profili Mësues') !== false) ? '2 (two)' : ((strpos($student->studyProgram->name, 'Integruar')!==false) ? '5 (five)' : '3 (three)') }} 
          academic years, full-time, and is completed with a total of {{ $student->studyProgram->ects_total }} 
          European Credit Transfer and Accumulation System (ECTS) credits, according to the attached curriculum (Annex 2).
      </p>

      <p>
        <strong>5.2</strong>
        At the end of the study program, a diploma is issued for <strong>{{ $student->studyProgram->name }}</strong>.
      </p>

      <p>
        <strong>5.3</strong> 
        The Student is required to fulfill all the obligations that enable graduation in the study program within
        {{ (strpos($student->studyProgram->name, 'Program 2-Vjeçar') !== false || strpos($student->studyProgram->name, 'Profili Mësues') !== false) ? '4' : ((strpos($student->studyProgram->name, 'Integruar') !== false) ? '10' : '6') }}
        years from the registration date.
      </p>

      <p>
        <strong>5.4</strong> 
        The academic year is organized into two semesters, each consisting of 16 weeks. 
        In necessary cases, the duration of the semester may be extended by the Academic Senate of Bedër University College.
      </p>

      <h2>Article 6 / Tuition fees</h2>

      <p>The tuition fees for the normal duration of studies, except as provided in Article 7 of this contract, will be as follows:<br>
        <strong>6.1</strong>The full annual tuition fee is in the amount of 

        {{-- @php
            $official_amount = $student->actual_fee != 0 ? $student->actual_fee : $student->studyProgram->fee->fee;

            // Check if the student is not Albanian
            if($student->citizenship != 3)
            {
                $official_amount = 3000;
            }
                                    
            $euro_value =  $official_amount;
            if ($euro_value == 1500) {
            $lek_value = 180000;
            } else if ($euro_value == 1750) {
            $lek_value = 230000;
            } else if ($euro_value == 2000) {
            $lek_value = 240000;
            } else if ($euro_value == 2200) {
            $lek_value = 264000;
            }else if ($euro_value == 3000) {
            $lek_value = 360000;
            }

            $final_euro_value = $euro_value * (100 - $student->scholarship_percent) / 100;
            $final_lek_value = $lek_value * (100 - $student->scholarship_percent) / 100;

            if($final_euro_value - 1000 > 0 && $final_euro_value - 1000 < 10 ) { $final_euro_value = 1000; }
        
        @endphp --}}

        <strong>{{ number_format($student->program_fee, 2) }}</strong> lek.<br>
        <strong>6.2</strong>
        Based on the Bedër University College "Tuition Fee Reduction" regulation and/or scholarship agreement, 
        the Student has received a reduction of the annual tuition fee at a rate of 
        <strong>{{ $student->scholarship_percent }}%</strong>
        @if ($student->scholarship)
          {{-- @php  
              if (strpos($student->scholarship->name, '|')) {
                  // Remove "YYYY-YYYY | " from the beginning of the string
                  $scholarshipName = preg_replace('/^\d{4}-\d{4} \| /', '', $student->scholarship->name);
              
                  // Remove "(x%)" from the end of the string
                  // $scholarshipName = preg_replace('/\s\(\d+%\) -/', ' -', $scholarshipName);
              }else {
                $scholarshipName = $student->scholarship->name;
              }
          @endphp --}}
          ({{ $student->scholarship->name_en }})
        @endif.
        
        <br>
        <strong>6.3</strong> 
        At the time of registration at Bedër University College, the Student must pay the registration fee as specified in Annex 4, 
        which is paid only once during the entire study period.<br>
        <strong>6.4</strong>
        If the student has received a tuition fee reduction, in accordance with the Bedër University College "Tuition Fee Reduction"
        regulation, then their full annual fee will be determined after this reduction.<br>
        <strong>6.5</strong>
        The Student loses the right to a tuition fee reduction if their overall average falls below the provisions of the "Tuition Fee Reduction" 
        regulation and/or scholarship agreement, as well as for other reasons specified in the "Tuition Fee Reduction" regulation.<br>
        <strong>6.6</strong> 
        The full annual fee for the first academic year of registration is paid in 4 (four) installments (up to 50% of the payment per semester) as follows:</p>

      <table class="info" align="center">
        <tr>
          <th>Installment</th>
          <th>Amount in Lek</th>
          {{-- <th>Amount in Euro</th> --}}
        </tr>
        <tr>
          <th colspan="3">1<sup>st</sup> Semester</th>
        </tr>
        <tr>
          <td>October</td>
          <td>{{ number_format(($student->calculated_fee / 4), 2) }} Lek</td>
          {{-- <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td> --}}
        </tr>
        <tr>
          <td>December</td>
          <td>{{ number_format(($student->calculated_fee / 4), 2) }} Lek</td>
          {{-- <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td> --}}
        </tr>
        <tr>
          <th colspan="3">2<sup>nd</sup> Semester</th>
        </tr>
        <tr>
          <td>March</td>
          <td>{{ number_format(($student->calculated_fee / 4), 2) }} Lek</td>
          {{-- <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td> --}}
        </tr>
        <tr>
          <td>May</td>
          <td>{{ number_format(($student->calculated_fee / 4), 2) }} Lek</td>
          {{-- <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td> --}}
        </tr>
      </table>

      <p>
        <strong>6.7</strong> 
        The tuition fee for the subsequent years of study is paid based on the academic calendar of the respective year, 
        approved by the Academic Senate of Bedër University College.<br>
        <strong>6.8</strong>
        Except for cases regulated by Article 7.2, in the event of the student's termination of relations with 
        Bedër University College before graduation, the tuition fees paid up to that point for the services not yet received are refundable.<br>
        <strong>6.9</strong> 
        The Student has the right to withdraw from the contract and be fully reimbursed for the payments made after attending the first class or 
        within seven days after signing the study contract, whichever of these dates is later.<br>
        <strong>6.10</strong> 
        If the student pays the tuition fee for 
        {{ (strpos($student->studyProgram->name, 'Program 2-Vjeçar') !== false || strpos($student->studyProgram->name, 'Profili Mësues') !== false) ? 'two' : ((strpos($student->studyProgram->name, 'Integruar') !== false)?'five':'three') }}
        years, the tuition fees for which the student has received the service are non-refundable; not those fees for 
        which the service has not yet been provided by the institution and which conflict with point 6.9.
      </p>

      <h2>Article 7 / Penalties</h2>
      <h3><strong>7.1</strong> Penalties for the student:</h3>

      <p>
        <ol type="a">
          <li>
            If the student extends the academic study period, they will lose the right to the reduction they have received based on the fee reduction regulation.
          </li>
          <li>
            If the student does not register for courses within the specified academic calendar, they will incur late penalties, 
            as specified in Annex 4. In all cases, course registration must be done no later than 10 (ten) days after the deadline specified in the academic calendar.
          </li>
          <li>
            If the student does not register for semester courses, they will pay penalties, as specified in Annex 4.
          </li>
        </ol>
      </p>

      <h3><strong>7.2</strong> Penalties for Bedër University College:</h3>

      <p>
        If Bedër University College's license is suspended or the study program is closed due to failure to meet legal or quality assurance criteria, 
        Bedër University College is obliged to take appropriate measures to reimburse the students and transfer them to other higher education institutions that 
        offer the same study programs.
      </p>

      <h2>Article 8 / Rights and obligations of the parties</h2>

      <h3>Bedër University College:</h3>

        <p>
          <strong>8.1</strong> Bedër University College, as one of th e contracting parties, has the following rights and obligations by providing:<br />
          <ol type="a">
            <li>
              Providing the highest quality of teaching at university levels, supported by contemporary methods and European standards.
            </li>

            <li>
              The most advanced academic staff, selected based on titles and academic degrees.
            </li>

            <li>
              The internal functioning acts and regulations of the teaching process, such as: regulations, codes of ethics, 
              behavior, dress code, and others, which are mandatory for implementation by the student
            </li>

            <li>
              Comfortable environments equipped with necessary lighting and heating, which will be at the service of the student for 
              the smooth conduct of the teaching process, such as: lecture halls, seminar rooms, workshop spaces, library, etc.
            </li>

            <li>
              Teaching materials, necessary textbooks for the teaching process available for a fee, ensuring that each course is covered with 
              theoretical materials and exercise books, as needed.
            </li>

            <li>
              Library services and internet access are provided to students in designated areas free of charge.
            </li>

            <li>Support for the student council and, as needed, funding of its activities.</li>

            <li>
              Bedër University College ensures the student in a secure environment for the entire planned duration of studies, 
              against the risks of activity interruption or other risks, following directives from the responsible ministries.
            </li>

            <li>
              Bedër University College has the right to use and publish images of students and is obligated to use them only within its mission.
            </li>

            <li>
              Bedër University College stores students' personal data in accordance with current legislation. All processes of storing and processing students' 
              personal data are carried out based on the principle of confidentiality and in compliance with the requirements of legislation for the protection of personal data.
            </li>

          </ol>
        </p>

        <h3>The student:</h3>

          <p>
            <strong>8.2</strong> Students have the following rights and responsibilities:<br>
            <ol type="a">

              <li>The student has all the rights and responsibilities specified in Law No. 80/2015 'On higher education and scientific research in 
                higher education institutions in the Republic of Albania,' in the Decision of the Council of Ministers No. 286, dated 06.4.2011, (amended), 
                in the statute and internal regulations of the University College, as well as in the current legislative and sub-legislative acts for
                private higher education in the Republic of Albania.
              </li>

              <li>
                The student has the right to be acquainted with the school performance card and accept it as part of this contract, through signing it.
              </li>

              <li>
                The student is obliged to comply with all the rules and procedures related to the selection of courses, attendance of the academic program, 
                the credits to be taken, or other matters regarding the teaching process, not explicitly stated in this contract. 
                The student is introduced to the 'Regulation of Studies and Exams' of the University College at the moment of signing this agreement.
              </li>

              <li>
                The student has the right to request in writing the non-publication of their image for marketing purposes.
              </li>

              <li>At the beginning of each semester, the student must register and choose courses in the internal electronic system.</li>

              <li>
                Students who have no more than three unsatisfactory grades on the verge of graduation have the right to apply for 
                additional exams, but not for more than three subjects in which they received unsatisfactory grades at the end of that semester. 
                In this case, the grade obtained in the exam replaces the previous grade.
              </li>

              <li>
                For other questions regarding the contract, which according to the student have not been adequately addressed by the institution, 
                they may address the relevant instances at the Ministry of Education and Sports, on the website www.arsimi.gov.al.
              </li>

              <li>
                The student has the right to complain about the institution by directly contacting the responsible instances at MES (Ministry of Education and Sports).
              </li>
            </ol>
          </p>

          <h2>Article 9 / Contract Termination</h2>

          <p>The contract will be terminated in the following cases:<br>
            <ol type="a">
              <li>Student's voluntary termination:<br>
                <strong>9.1</strong> 
                automatically upon the completion of the academic cycle of studies and the attainment of the diploma and/or 
                certificate by the Student, pertaining to the achievement of the subject for which this Contract is made;<br>
                <strong>9.2</strong> 
                when the student submits a written request to the competent authority for disconnection from the University College. 
                Upon contract termination (deregistration), the Student must submit a written request. If the written request is made after the 
                semester has started, the University College will refund to the Student the tuition fee for the subsequent academic semesters, 
                if paid, and retain a fee of 11000 (eleven thousand) lek as compensation for the unilateral termination of the Contract by 
                the Student before the end of the term;<br>
                <strong>9.3</strong> 
                by decision of the Rectorate, when the student has exceeded the maximum study period in a program;<br>
                <strong>9.4</strong> 
                when the student departs by the decision of the Ethics Council due to violations of the relevant provisions of the student discipline regulations<br>
                {{-- <strong>9.5</strong>
                when the student fails to re-register for
                {{ (strpos($student->studyProgram->name, 'Program 2-Vjeçar') !== false || strpos($student->studyProgram->name, 'Profili Mësues') !== false) ? 'three' : ((strpos($student->studyProgram->name, 'Integruar') !== false) ? 'four' : 'four') }}
                consecutive semesters. --}}
                <br>
                In case the Student has financial obligations to the University College, settling the outstanding payments, as per this Contract, 
                is a necessary condition for contract termination and providing the Student with the relevant documentation from the 
                University College (diploma, grade transcript, certificates, etc.).  
                <br>
                After the termination of the Contract, the Student is 
                obliged to return to the University College everything that belongs to the University College and is in their possession.
                <br>
                In the event of termination of this Contract, in compliance with the above provisions, the University College is exempted from 
                liability for damages that may be caused to the Student, as a result of the termination of the Contract;
              </li>
              <li>
                Unilateral termination of the Contract for reasonable causes by the University College:<br>
                <strong>9.5</strong> 
                In case the Student fails to submit the required documentation for registration within the specified deadline;<br>
                <strong>9.6</strong>
                In cases where the Student has not settled any financial obligations within 1 (one) year from the date of the Contract conclusion;<br>
                <strong>9.7</strong> 
                Upon the completion of the maximum study period according to Law No. 80/2015 and the regulations of the University College.
                <br>
                The parties have the right to unilaterally terminate the contract after the start of the first academic year.
                <br>
                In case of the inability to benefit from the study program, the parties discuss the terms of the contract or resolve it.
                <br>
                The reimbursement period by the University College is 120 (one hundred twenty) days from the date of the request for contract termination.
              </li>
            </ol>
          </p>

            <h2>Article 10 / Final Provisions</h2>

            <p>
              <strong>10.1</strong> 
              Any disagreement that may arise between the parties regarding the implementation or interpretation of 
              the provisions of this contract must be resolved amicably between them; otherwise, the First Instance Court, 
              Tirana, has jurisdiction to settle the dispute.<br>
              <strong>10.2</strong> 
              For all matters not stipulated in the contract, the provisions of the Civil Code of the Republic of Albania shall apply.<br>
              <strong>10.3</strong> 
              This contract is drafted in Tirana, in two original and authentic copies in the English language, one for the registrar’s office and one for the student.<br>
              <strong>10.4</strong> 
              This contract may be revised if the Ministry responsible for Education and Finance issues instructions that 
              may affect the elements and form of the contract, without compromising its essential elements.<br>
              <strong>10.5</strong> 
              This contract is accompanied by the performance document of the University College (Annex 3).<br>
              <strong>10.6</strong>
              The regulations of the University College, the regulations of the respective study program, the Code of Ethics, with all modifications that 
              may occur, are published on the official website of Bedër University College and notified to the Student, forming an integral part of this Contract.<br>
              <strong>10.7</strong> 
              Changes in the regulations, carried out according to the procedures defined in the Statute and the law on higher education and 
              scientific research in institutions of higher education in the Republic of Albania, are not considered amendments to the contract terms.
            </p>

            <br>

            <p text-align="justify">
              <strong>Bedër University College</strong>, 
              represented by the Administrator of Bedër University College or a person authorized by them.
            </p>
            <br><br>

            <p>....................................................................................................... (Name, Surname, Signature)</p>
            <br><br>
            <p text-align="justify">
              <strong>The student:</strong>
              I declare that I am not registered and not concurrently enrolled in any other study program in other higher education institutions. 
              I declare that I understand this contract is binding. My signature below attests that I have read, understood, and agreed to my rights and 
              responsibilities, as well as the contract termination and refund rules, which have been explained to me thoroughly. Furthermore, 
              I declare that I undertake to maintain the confidentiality of the contract.
            </p>
            <br><br>

            <p>....................................................................................................... (Name, Surname, Signature, Date)</p>
  </div>
</body>

</html>
