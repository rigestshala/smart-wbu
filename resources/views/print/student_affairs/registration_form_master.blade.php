<!DOCTYPE html>
<html>
<head>
    <style type="text/css">
        body {
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #000;
            padding-top: 0px;
            line-height: 25px;
        }

        p {
            text-align: justify;
        }

        h1, h2 {
            /* font-size: 15px; */
            /* margin-bottom: 2pt; */
            /* padding-bottom: 10px; */
            text-align: center;
        }

        h2 {
            text-align: center;
            padding-bottom: 10px;
        }

        h3 {
           background-color: #e5e7eb;
           padding-left: 2px;
        }

        .container {
            width: 100%;
            margin: 0 auto;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 25px; 
        }

        table th, table td {
            border: none;
            padding-bottom: 5px;
            padding-top: 5px;
            text-align: left;
        }

        table th {
            width: 40%;
        }

        .sign {
            font-size: 12px;
            margin-top: 60px;
        }

        .sign strong {
            font-size: 13px;
            margin-bottom: 20px;
        }

        div.sign .left {
            width:50%;
            float:left;
        }
        
        div.sign .right {
            width:48%;
            float:right;
            text-align:right;
        }
        @page {
            margin-top: 5rem;
            margin-bottom: 8rem;
            footer: footer;
        }
        @page :first {
            margin-top: 2rem;
            margin-bottom: 8rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <table style="border: none">
            <tr>
                <td style="border: none;"><img src="logo-beder.png" style="height:auto; width:280px;"></td>
                <td style="text-align: right; border: none;"><img src="foto.png" style="height:auto; width:100px;"></td>
            </tr>
         </table>
        <h1 style="text-align: center; padding-top: 10px;">FORMULAR REGJISTRIMI</h1>
        {{-- <h2>PROGRAMET BACHELOR/INTEGRUAR/PROFESIONALE</h2> --}}
        <h2 style="text-align: center;">VITI AKADEMIK 2024-2025</h2>
    
        <p><strong>Politika afatgjatë e Kolegjit Universitar “Bedër”</strong> është t’i ofrojë çdokujt mundësi të njëjta pa dallime raciale apo kombësie. Asnjë studenti nuk do t’i refuzohet pranimi dhe nuk do t’i bëhet asnjë diskriminim me bazë gjinie, feje, race, ngjyre, aftësie të kufizuar dhe kombësie.</p>
    
        {{-- <table>
            <tr>
                <th style="padding-top: -10px; padding-bottom: -50px;">Programi i studimit</th>
                <td style="padding-top: -10px; padding-bottom: -50px;">: {{ $student->studyProgram->name }}</td>
            </tr>
        </table> --}}

        <p><strong>Programi i studimit: </strong> {{ $student->studyProgram->name }}</p>

        <h3>TË DHËNAT PERSONALE</h3>
        <table>
            <tr>
                <th>Emër / Mbiemër</th>
                <td>: {{ $student->first_name }} {{ $student->last_name }}</td>
            </tr>
            <tr>
                <th>Gjinia</th>
                <td>: {{ $student->gender ? "Mashkull" : "Femër" }}</td>
            </tr>
            <tr>
                <th>Emri i babait</th>
                <td>: {{ $student->father_name }}</td>
            </tr>
            <tr>
                <th>Emri i nënës</th>
                <td>: No info from system</td>
            </tr>
            <tr>
                <th>Vendlindja</th>
                <td>: {{ $student->birthplace_city }}</td>
            </tr>
            <tr>
                <th>Datëlindja</th>
                <td>: {{ $student->birthdate->format('d.m.Y') }}</td>
            </tr>
            <tr>
                <th>Bashkia</th>
                <td>: {{ $student->birthplace_municipality }}</td>
            </tr>
            <tr>
                <th>Fshati / Qyteti</th>
                <td>: {{ $student->birthplace_city }}</td>
            </tr>
            <tr>
                <th>Nr. Personal / Lloji i dokumentit</th>
                <td>: {{ $student->id_personal_number }} / {{ $student->id_document_type == 'id' ? 'Kartë Identiteti' : 'Pasaportë'  }}</td>
            </tr>
            <tr>
                <th>Shtetësia</th>
                <td>: {{ $student->nationality->nationality_female_sh }}</td>
            </tr>
            <tr>
                <th>Gjendja civile</th>
                <td>: {{ $student->albanian_marital_status }}</td>
            </tr>
        </table>
    
        <h3>VENDBANIMI DHE INFORMACIONI RRETH KONTAKTIT</h3>
        <table>
            <tr>
                <th>Bashkia</th>
                <td>: {{ $student->address_municipality }}</td>
            </tr>
            <tr>
                <th>Rrethi</th>
                <td>: {{ $student->address_district }}</td>
            </tr>
            <tr>
                <th>Fshati / Qyteti</th>
                <td>: {{ $student->address_city }}</td>
            </tr>
            <tr>
                <th>Cel.</th>
                <td>: {{ $student->phone }}</td>
            </tr>
            <tr>
                <th>E-mail</th>
                <td>: {{ $student->personal_email }}</td>
            </tr>
            <tr>
                <th>Cel. i babait</th>
                <td>: {{ $student->father_phone }}</td>
            </tr>
            <tr>
                <th>Cel. i nënës</th>
                <td>: {{ $student->mother_phone }}</td>
            </tr>
            <tr>
                <th>Cel. i kujdestarit ligjor</th>
                <td>: TODO</td>
            </tr>
            <tr>
                <th>Adresa gjatë periudhës së arsimimit</th>
                <td>: {{ $student->address }}</td>
            </tr>
        </table>
    
        <pagebreak>
        <h3>TË DHËNAT E SHKOLLIMIT TË MESËM</h3>
        <table>
            <tr>
                <th>Shkolla e mesme</th>
                <td>: {{ $student->highSchool->school_name }}</td>
            </tr>
            <tr>
                <th>ID e Maturës Shtetërore</th>
                <td>: {{ $student->highSchool->diploma_no }}</td>
            </tr>
            <tr>
                <th>Viti i maturimit</th>
                <td>: {{ $student->highSchool->graduation_date->year }}</td>
            </tr>
            <tr>
                <th>Mesatarja</th>
                <td>: {{ $student->highSchool->average }}</td>
            </tr>
            <tr>
                <th>Mesatarja VKM</th>
                <td>: {{ $student->highSchool->average_vkm }}</td>
            </tr>
            <tr>
                <th>Lloji i shkollës</th>
                <td>: {{ ucfirst($student->highSchool->school_type == 'public' ? "Publike" : "Private") }}</td>
            </tr>
            <tr>
                <th>Qyteti</th>
                <td>: {{ $student->highSchool->school_city }}</td>
            </tr>
            <tr>
                <th>Shteti</th>
                <td>: {{ $student->highSchool->country->name }}</td>
            </tr>
        </table>
        
        <h3>TË DHËNAT E SHKOLLIMIT TË LARTË</h3>
        <table>
            <tr>
                <th>Universiteti</th>
                <td>: {{ $student->previousUniversity->school_name }}</td>
            </tr>
            <tr>
                <th>Fakulteti</th>
                <td>: {{ $student->previousUniversity->faculty }}</td>
            </tr>
            <tr>
                <th>Departmenti</th>
                <td>: {{ $student->previousUniversity->department }}</td>
            </tr>
            <tr>
                <th>Programi</th>
                <td>: {{ $student->previousUniversity->program }}</td>
            </tr>
            <tr>
                <th>Mesatarja</th>
                <td>: {{ $student->previousUniversity->average }}</td>
            </tr>
            <tr>
                <th>Qyteti</th>
                <td>: {{ $student->previousUniversity->school_city }}</td>
            </tr>
            <tr>
                <th>Shteti</th>
                <td>: {{ $student->previousUniversity->country?->name }}</td>
            </tr>
            <tr>
                <th>Viti i diplomimit</th>
                <td>: {{ $student->previousUniversity->graduation_date?->year }}</td>
            </tr>
        </table>
    
        @if ($student->languageInfo->isNotEmpty())
            <h3>TË DHËNAT E GJUHËVE TË HUAJA</h3>
            <table>
                <tr>
                    <th>Gjuhët</th>
                    <td>Niveli</td>
                </tr>
                @foreach ($student->languageInfo as $language)
                <tr>
                    <th>{{ $loop->iteration }}. {{ $language->language->name }}</th>
                    <td>: {{ $language->albanian_description }}</td>
                </tr>
                @endforeach
            </table>
        @endif
    
        <h3>LEJE PËR INFORMACIONIN E DHËNË</h3>
        <p>Duke u bazuar në ligjin nr. 9887 të datës 10.03.2008 rreth “Ruajtjes së Informacioneve Personale” dhe në përshtatje me Ligjin e Arsimimit të Lartë autorizoj Kolegjin Universitar “Bedër” të përdorë informacionet e mia personale të rradhitura më sipër. Unë mirëkuptoj që përdorimi i informacioneve përfshin mbledhjen, regjistrimin, depozitimin, sistemimin, përshtatjen, rregullimin, këshillimin, përdorimin, bllokimin, fshirjen pjesore apo komplete të tyre, transferimin ose çfarëdolloj procesi tjetër të ngjashëm.</p>
        <p>Gjithashtu mirëkuptoj që kam të drejtë që këtë autorizim t’a anulloj me shkrim ose t’a quaj të pavlefshëm kur të jetë e arsyeshme. Me firmën time autorizoj përdorimin e informacioneve të mësipërme.</p>
    
        @if ($student->studyProgram->type == 'master')
            <pagebreak>
        @endif
        <h3>DEKLARATA E STUDENTIT</h3>
        <p>Unë dëshmoj që i gjithë informacioni i plotësuar nga ana ime në këtë formular aplikimi është i plotë dhe i saktë. Unë pranoj që aplikimi im të anullohet në rast se informacioni i deklaruar është jo i saktë.</p>
        <p>Jam dakord</p>
        <div style="padding-left: 70px; padding-top: -40px;">
            <img src="checkbox.png" width="30" alt="">
        </div>
        
        <div class="sign">
            <div class="left">Nënshkrimi: _______________________________ </div>
            <div class="right">Datë: _____ /_____ / 2024</div>
        </div>
    </div>

    <htmlpagefooter name="footer">
        <div style="color:#555; margin-bottom:2em; font-size:10px;">BU-FRM-008-008-AL  Pub. Date: 01/10/2012 Upd: 02</div>
    </htmlpagefooter>

    <setpagefooter name="footer"/>
</body>
</html>
