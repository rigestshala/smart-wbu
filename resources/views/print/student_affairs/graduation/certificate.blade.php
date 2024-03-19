<html>
<head>
<meta charset=utf-8 />
<style type="text/css">

body {
    margin:0;
    padding:0;
    font-family: times;
    font-size:10pt;
    color:#000;
    padding-top:10pt;
    line-height:25px;
}

p {
    text-align:justify;
}

h1 {
    font-size:15px;
    margin-bottom:2pt;
    padding-bottom:10px;
}

h2 {
    font-size:14px;
    margin-bottom:2pt;
    padding-bottom:10px;
    text-align:center;
}

div.head {
    margin-bottom:35pt;
}

div.head .left {
    width:50%;
    float:left;
}

div.head .right {
    width:48%;
    float:right;
    text-align:right;
}

.container {
    width:100%;
    margin:0 auto;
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
    font-weight: normal;
}
table td {
	border-width: 0px;
	padding: 5px;
	border-style: solid;
}

table.info {
    border-collapse:collapse;
    width:60%;
    margin:0 0;
    color:#000;
    font-size:10pt;
    margin-bottom: 1mm;
}

table.info td {
    border:1px solid #999;
    padding:5px;
}

table.info th{
    border:1px solid #999;
    text-align:left;
    padding:5px;
}

div.sign {
    font-size:10pt;
    margin-top:60px;
}

div.sign strong {
    font-size:10pt;
    margin-bottom: 0;
}
</style>
</head>
<body>
<div class="container">

    <h1>ZYRA E SEKRETARISË MËSIMORE</h1>
    
    <div class="head">
        <div class="left">Nr. Prot : ________</div>
        <div class="right">Tiranë, më ____ . ____ . _______</div>
    </div>
    
    <h2 style="margin-bottom: 1cm;">VËRTETIM I PËRKOHSHËM DIPLOMIMI</h2>

    <table class="info" style="width: 100%;">
        <tr>
            <th width="55%">Emri Mbiemri</th>
            <td width="45%">:  &nbsp;&nbsp; {{ $student->full_name }}</td>
        </tr>
        <tr>
            <th>Atësia</th>
            <td>: &nbsp;&nbsp; {{ $student->father_name }}</td>
        </tr>
        <tr>
            <th>Datëlindja / Vendlindja</th>
            <td>: &nbsp;&nbsp;
                {{ $student->birthdate->format('d.m.Y') }} / {{ $student->birthplace_city }}
            
                @if ($student->birthplace_country_sh && $student->birthplace_country_sh !== 'Shqipëri')
                    , {{ $student->birthplace_country_sh }}
                @endif
            </td>
        </tr>
        @if ($student->study_program_id != 45)  {{-- Not Psycho-Pedagogical Formation  --}}  
            <tr>
                <th>Nr. i Matrikullimit</th>
                <td>: &nbsp;&nbsp; {{ $student->matricullation_number }}</td>
            </tr>
        @endif
        <tr>
            <th>Kohëzgjatja normale e programit të studimit</th>
            <td>: &nbsp;&nbsp; 
                @if ($student->study_program_id != 45)  {{-- Not Psycho-Pedagogical Formation  --}}  
                    {{ $student->studyProgram->ects_total / 60 }} Vite Akademike
                @else
                    1 Semestër
                @endif
            </td>
        </tr>
        <tr>
            <th>Data e fillimit të studimeve</th>
            <td>: &nbsp;&nbsp; {{ $student->reg_date->format('d.m.Y') }}</td>
        </tr>
        <tr>
            <th>Data e përfundimit të studimeve
                @if ($student->study_program_id != 45)
                    @if ($student->studyProgram->type === 'bachelor')
                        të Ciklit të Parë
                    @else
                        të Ciklit të Dytë
                    @endif
                @endif
            </td>
            <td>: &nbsp;&nbsp; {{ $student->graduation->graduation_date->format('d.m.Y') }}</td>
        </tr>
        <tr>
            <th>Forma e studimit</th>
            <td>: &nbsp;&nbsp; Kohë e Plotë</td>
        </tr>
    </table>

    <p>
        Dëshmohet se ka përfunduar me sukses studimet e programit <span style="text-transform: uppercase;">{{ $student->studyProgram->name }}</span>, në datën {{ $student->graduation->graduation_date->format('d.m.Y') }}
        dhe fiton të gjitha të drejtat që burojnë prej tij.
    </p>
    <p>
        Ky VËRTETIM I PËRKOHSHËM I DIPLOMIMIT është i vlefshëm deri në çastin e marrjes në dorëzim të @if ($student->study_program_id != 45) diplomës. @else certifikatës. @endif
    </p>
    <p style="padding-bottom: 2.5cm;">
        Ky vërtetim lëshohet me kërkesën e të interesuarit.
    </p>

    <table style="text-align: center; width: 100%;">
        <tr>
            <td width="50%;">
                <div class="sign">
                    <strong>Gesjana KABA</strong><br/>
                    Përgjegjëse pranë Zyrës së Sekretarisë Mësimore
                </div>
            </td>
            <td width="50%;">
                <div class="sign">
                    <strong>Prof.Dr. Gjergji SINANI</strong><br/>
                    Rektor
                </div>
            </td>
        </tr>
    </table>
</div>
</body>
</html>
