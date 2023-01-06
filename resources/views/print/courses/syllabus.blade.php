<html>
<head>
<meta charset=utf-8 />
<style type="text/css">

body {
    margin:0;
    padding:0;
    /* font-family: "Helvetica"; */
    font-size:13px;
    color:#000;
    padding-top:10pt;
    line-height:25px;
}

@font-face {
    /* font-family: "Helvetica"; */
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
    font-size:16px;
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
}
table td {
	border-width: 0px;
	padding: 5px;
	border-style: solid;
}

table.info {
    border-collapse:collapse;
    /* width:60%; */
    margin:0 0;
    color:#000;
    margin-bottom:2em;
    font-size:13px;
}

table.info td {
    border:1px solid #999; */
    padding:1px;
}

table.info th{
    border:1px solid #999; */
    text-align:left;
    padding:1px;
}

div.sign {
    font-size:13px;
    margin-top:60px;
}

div.sign strong {
    font-size:13px;
    margin-bottom:20px;
}

footer {
    position: fixed; 
    bottom: -5mm; 
    left: 0px; 
    right: 0px;
    height: 50px; 
}
</style>
</head>
<body>
<div class="container">

    <h1>{{ $course->code }}</h1>
    <h2>Syllabus</h2>

    <div class="head">
        <div class="left">  : ________</div>
        <div class="right">  ____ . ____ . _______</div>
    </div>

    <table class="info">
        <tr>
            <th width="20%">  Description  </th>
            <td width="80%">{{ $course->syllabusAlb->course_desc }}</td>
        </tr>
        <tr>
            <th> </th>
            <td>: hey</td>
        </tr>
        <tr>
            <th>hey</th>
            <td>: hey</td>
        </tr>
        <tr>
            <th>hey</th>
            <td>: hey</td>
        </tr>
        <tr>
            <th></th>
            <td>:- hey </td>
        </tr>
        <tr>
            <th>hey</th>
            <td>: hey</td>
        </tr>
        <tr>
            <th>hey</th>
            <td></td>
               
        </tr>
        <tr>
            <th>hey</th>
            <td></td>
        </tr>
        <tr>
            <th>hey</th>
            <td>: hey</td>
        </tr>
        <tr>
            <th>hey</th>
            <td> </td>
        </tr>
    </table>
   
   
    <div class="sign">
        <strong>Bismiljana Demaj</strong><br/>
        elsid
    </div>
</div>
<footer>
    <div style="color:#555; margin-bottom:2em; font-size:10px;">BU-FRM-010-008-AL  Pub. Date: 01/10/2012 Upd: 01</div>
</footer>
</body>
</html>