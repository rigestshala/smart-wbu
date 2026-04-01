<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Transcript Verification - Western Balkans University</title>

<style>

:root{
    --primary:#2c3e50;
    --secondary:#ecf0f1;
    --text-light:#7f8c8d;
    --text-dark:#34495e;
}

body{
    font-family: Arial, sans-serif;
    background:#f9f9f9;
    text-align:center;
    padding:50px;
}

.container{
    background:#fff;
    padding:40px;
    border-radius:10px;
    box-shadow:0 4px 12px rgba(0,0,0,.1);
    max-width:1000px;
    margin:auto;
}

h1{
    color:var(--primary);
    font-size:24px;
    margin-bottom:20px;
}

p{
    color:var(--text-light);
    font-size:16px;
}

.transcript-info{
    margin-top:30px;
    font-size:18px;
    color:var(--text-dark);
}

.university-info{
    margin-top:40px;
    font-size:14px;
    color:#95a5a6;
}

.university-info a{
    color:#2980b9;
    text-decoration:none;
}

.university-info a:hover{
    text-decoration:underline;
}

.totals-wrapper{
    width:100%;
    overflow-x:auto;
    margin-top:30px;
}

.totals-table{
    width:100%;
    min-width:540px;
    border-collapse:collapse;
    font-size:14px;
}

.totals-table th,
.totals-table td{
    border:1px solid #ddd;
    padding:8px 12px;
    text-align:center;
}

.totals-table thead tr:first-child th{
    background:var(--primary);
    color:#fff;
    text-align:left;
}

.totals-table thead tr:last-child th{
    background:var(--secondary);
    color:var(--primary);
}

.totals-table tbody td:first-child{
    text-align:left;
    font-weight:bold;
    color:var(--text-dark);
}

.highlight{
    background:var(--secondary);
    font-weight:bold;
}

@media (max-width:640px){

body{ padding:16px; }

.container{
    padding:20px 16px;
    border-radius:8px;
}

h1{ font-size:20px; }

p{ font-size:14px; }

.transcript-info{ font-size:15px; }

.totals-table th,
.totals-table td{
    padding:6px 8px;
    font-size:12px;
}

}

</style>
</head>

<body>

<div class="container">

<h1>Transcript Verification</h1>

<p>
This page confirms the authenticity of a transcript issued by  
<strong>WESTERN BALKANS University</strong>.
</p>

<div class="transcript-info">
<p><strong>Control Number:</strong> {{ $transcript->control_number }}</p>
</div>

<p>
This transcript has been officially verified. Any modification or alteration
will void its authenticity.
</p>

<div class="totals-wrapper">

<table class="totals-table">

<thead>
<tr>
<th colspan="7">Transcript Totals</th>
</tr>

<tr>
<th></th>
<th>Credit Attempted</th>
<th>Credit Completed</th>
<th>ECTS Attempted</th>
<th>ECTS Completed</th>
<th>Average (10pt)</th>
<th>CGPA (4pt)</th>
</tr>
</thead>

<tbody>

<tr>
<td>Total Institution</td>
<td>{{ $transcriptTotals['total_credit'] }}</td>
<td>{{ $transcriptTotals['total_credit_comp'] }}</td>
<td>{{ $transcriptTotals['total_ects'] }}</td>
<td>{{ $transcriptTotals['total_ects_comp'] }}</td>
<td class="highlight">{{ $transcriptTotals['total_overten_average'] }}</td>
<td class="highlight">{{ $transcriptTotals['total_overfour_average'] }}</td>
</tr>

<tr>
<td>Total Transfer</td>
<td>{{ $transcriptTotals['transfer_credit'] }}</td>
<td>{{ $transcriptTotals['transfer_credit_comp'] }}</td>
<td>{{ $transcriptTotals['transfer_ects'] }}</td>
<td>{{ $transcriptTotals['transfer_ects_comp'] }}</td>
<td class="highlight">{{ $transcriptTotals['transfer_overten_average'] }}</td>
<td class="highlight">{{ $transcriptTotals['transfer_overfour_average'] }}</td>
</tr>

<tr>
<td>Overall</td>
<td>{{ $transcriptTotals['overall_credit'] }}</td>
<td>{{ $transcriptTotals['overall_credit_comp'] }}</td>
<td>{{ $transcriptTotals['overall_ects'] }}</td>
<td>{{ $transcriptTotals['overall_ects_comp'] }}</td>
<td class="highlight">{{ $transcriptTotals['overall_overten_average'] }}</td>
<td class="highlight">{{ $transcriptTotals['overall_overfour_average'] }}</td>
</tr>

</tbody>

</table>
</div>

<div class="university-info">
<p>
WESTERN BALKANS University  
<br>Official Website: <a href="https://wbu.edu.al">wbu.edu.al</a>
</p>
</div>

</div>

</body>
</html>