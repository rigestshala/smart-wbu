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
    text-align: left;
    margin-top: 0;
    padding-left: 10px;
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

/* table {
    border-width: 0px;
    border-spacing: 0px;
    /* border-style: none; 
    border-collapse: collapse;
} */

table {
    border-collapse: collapse;
    width: 100%;
}

table, th, td {
    border: 1px solid black;
}

table th, table td {
    padding: 5px;
    text-align: left;
}

/* table th {
    border-width: 0px;
    padding: 5px;
    border-style: solid;
}

table td {
    border-width: 0px;
    padding: 5px;
    border-style: solid;
} */

table.info {
    border-collapse: collapse;
    width: 80%;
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
        {{-- <div style="color:#555; font-size:10px;">BU-CON-008-003-AL Pub. Date: 01/10/2012 Upd: 03</div> --}}
        <div align="center">{PAGENO} / {nbpg}</div>
    </htmlpagefooter>
    
    <setpagefooter name="footer"/>

    <h2 style="text-align: center"><u>KONTRATË SHËRBIMI</u></h2>

    <p style="padding-left: 10px;">
      Sot mё datё <strong>{{ $student->reg_date->format('d.m.Y') }}</strong> lidhet kjo Kontratë Shërbimi dypalëshe ndërmjet: 
    </p>

    <p>
      <ol type="1">
        <li>
          <strong>Universiteti “WESTERN BALKANS”</strong>, licencuar me Vendimin e Këshillit të Ministrave nr. 679, datë 10.11.2021, me adresë në Rr. Tiranë-Rinas, Km.7, Kashar, Tiranë/Shqipëri, pjesë e “Western Balkans Univeristy” sh.p.k., regjistruar pranë organeve tatimore me nr. NUIS M02313010F. Kjo kontratë shërbimi e përfaqësuar nga Përgjegjësi i Zyrës së Sekretarisë Mësimore, e autorizuar me vendim të Bordit të Administrimit, (në vijim të kësaj kontrate “Universiteti”),
        </li>
        <li>
          <strong>Studenti</strong>, të dhënat e të cilit janë si më poshtë, me zotësi të plotë juridike për të vepruar (në  vijim të kësaj kontrate “Studenti”):
        </li>
      </ol>
    </p>

    <table class="info" align="center">
      <tbody>
        <tr>
          <td>Emër Mbiemër</td>
          <td>{{ $student->fullName }}</td>
        </tr>
        <tr>
          <td>Atësia</td>
          <td>{{ $student->father_name }}</td>
        </tr>
        <tr>
          <td>Datëlindja</td>
          <td>{{ $student->birthdate->format('d.m.Y') }}</td>
        </tr>
        <tr>
          <td>Vendlindja</td>
          <td>{{ $student->birthplace_city }} - {{ $student->birthplaceCountry->name_sh ? $student->birthplaceCountry->name_sh : $student->birthplaceCountry->name }}</td>
        </tr>
        <tr>
          <td>Shtetësia</td>
          <td>{{ $student->nationality->nationality }}</td>
        </tr>
        <tr>
          <td>Nr. i pasaportës ose kartës së identitetit</td>
          <td>{{ $student->id_personal_number }}</td>
        </tr>
        <tr>
          <td>Nr. i Diplomës së Maturës Shtetërore</td>
          <td>{{ $student->highSchool->name }}</td>
        </tr>
        <tr>
          <td>Adresa</td>
          <td>{{ $student->address_city }} - {{ $student->addressCountry->name_sh ? $student->addressCountry->name_sh : $student->addressCountry->name }}</td>
        </tr>
        <tr>
          <td>Nr. i telefonit personal</td>
          <td>{{ $student->phone }}</td>
        </tr>
        <tr>
          <td>Nr. i telefonit të njërit nga prindërit</td>
          <td></td>
        </tr>
        <tr>
          <td>E-mail</td>
          <td> {{ $student->email }}</td>
        </tr>
      </tbody>
    </table>

    <p>
      <i> Të dy palët njohin kompetencën e tyre dhe shprehin lirisht vullnetin e tyre për të lidhur këtë kontratë (në vijim “Kontratë”). </i>
    </p>

    <p><strong>Baza ligjore</strong></p>

    <p>
      Kjo kontratë mbështetet në Ligjin nr. 7850, datë 29.07.1994 “Kodi Civil i Republikës së Shqipërisë”, 
      i ndryshuar, dhe në Ligjin nr. 80/2015, datë 22.07.2015 “Për arsimin e lartë dhe kërkimin shkencor në 
      institucionet e arsimit të lartë në Republikën e Shqipërisë”, në  Vendimin e Këshillit të Ministrave  nr. 679, 
      datë 10.11.2021 “Për hapjen e Institucionit të Arsimit të Lartë, jopublik Universiteti “Western Balkans”, 
      në Statutin dhe në Rregulloren Themelore të Universitetit “Western Balkans” si dhe në dispozitat ligjore dhe 
      nënligjore në fuqi që kanë të bëjnë me arsimin e lartë  në Republikën e Shqipërisë. 
    </p>


    <h2>Neni 1 - Objekti i kontratës</h2>

    <ol type="1">
      <li>Objekti i kësaj kontrate është ofrimi me cilësi të lartë i programit të studimit të ciklit të parë nga ana e Universitetit Western Balkans, referuar nivelit 6 të Kornizës Shqiptare të Kualifikimeve.</li>
      
      <li>Programet e studimeve të ciklit të parë, synojnë pajisjen me njohuritë bazë, mbi metoda, parime shkencore të përgjithshme, formimin e shprehive të veçanta në një llojshmëri të gjerë profesionesh e specialitetesh, si dhe krijimin e të gjitha kushteve të nevojshme për përfitimin maksimal të Studentit.</li>

      <li>Studenti ka fituar të drejtën për të ndjekur Programin e Integruar të studimeve të Ciklit të Dytë {{ $student->studyProgram->name }}, në Fakultetin e ..........................., gjatë viteve akademike 2025-202...</li>

      <li>Programi i studimit të ciklit të parë, i parashikuar në pikën 1.3 të kësaj kontrate, ka një kohëzgjatje normale të barabartë me  3 (tre) vite akademike me kohë të plotë dhe realizohet me një total prej 180 kreditesh ECTS, sipas planit mësimor përkatës të publikuar në Guidën e Studentit.</li>

      <li>Në përfundim të programit të studimit të ciklit të parë të studimeve lëshohet diploma {{ $student->studyProgram->name }}</li>

      <li>Studenti është i detyruar të përmbushë brenda 6 ( gjashtë ) viteve akademike nga data e regjistrimit të gjitha detyrimet që i mundësojnë diplomimin në programin e studimit të ciklit të parë.</li>

      <li>Viti akademik organizohet në dy semestra. Në bazë të rregullores përkatëse, organizohet edhe semesteri i verës, i cili nuk është i detyrueshëm për studentët.</li>
    </ol>


    <h2>Neni 2 / Kushtet e kontratës</h2>
    <p>
      <strong>2.1</strong> Për t’u regjistruar në programet e studimit që zhvillohen në gjuhën angleze, Studenti duhet të dëshmojë njohjen e gjuhës angleze në nivelin minimal të kërkuar nga ana e Universitetit duke kaluar me sukses Provimin e Mjaftueshmërisë së gjuhës angleze të organizuar nga ana e Universitetit ose duke paraqitur një certifikatë të njohur ndërkombëtarisht, të vlefshme në bazë të kuadrit ligjor dhe nënligjor në fuqi, e cila vërteton njohjen e gjuhës angleze. Në rast mosdorëzimi të këtij dokumenti brenda afatit të përcaktuar nga ana e Universitetit, Universiteti “Western Balkans” çregjistron studentin në fjalë.
    </p>

    <p>
      <strong>2.2</strong> Në rastet kur Studenti ka kryer studimet në një shkollë të mesme ku mësimdhënia zhvillohet tërësisht në gjuhën angleze, duhet të dorëzojë një vërtetim të lëshuar nga shkolla e mesme i cili dëshmon që studenti ka zhvilluar mësimin tërësisht në gjuhën angleze.
    </p>

    <p>
      <strong>2.3</strong> Për t’u regjistruar në programet e studimit të ciklit të parë që zhvillohen në gjuhën shqipe, Studenti përjashtohet nga detyrimi për të dorëzuar dokumentin që vërteton njohen e gjuhës angleze.
    </p>

    <p>
      <strong>2.4</strong> Për t’u regjistruar në programin e studimit të zgjedhur, Studenti duhet të dorëzojë personalisht ose nëpërmjet përfaqësuesit të autorizuar nga ana e tij, dokumentacionin e parashikuar nga kuadri ligjor dhe nënligjor në fuqi si dhe mandatpagesën e tarifës së aplikimit, e parashikuar në pikën 4.2 të kësaj kontrate.
    </p>

    <p>
      <strong>2.5</strong> Studenti shtetas i huaj duhet të paraqesë edhe dokumentin që vërteton njohjen e gjuhës shqipe, fituar në Fakultetin e Historisë dhe Filologjisë të Universitetit të Tiranës, për rastet kur regjistrohet në një program studimi që zhvillohet në gjuhën shqipe. Studenti shtetas i huaj që ka kombësi shqiptare dhe ka njohuri shumë të mira të gjuhës shqipe, mund të paraqesë çdo dokument nga vendi i origjinës që provon njohjen e gjuhës shqipe.
    </p>

    <p>
      <strong>2.6</strong> Studenti shtetas i huaj që ka gjuhën angleze si gjuhë zyrtare në vendin e tij të origjinës përjashtohet nga detyrimi për dorëzimin e dokumentit që vërteton njohjen e gjuhës angleze në nivelin minimal të kërkuar nga ana e Universitetit. Studenti shtetas i huaj duhet të dorëzojë një vërtetim të lëshuar nga shkolla e mesme i cili dëshmon që studenti ka zhvilluar mësimin tërësisht në gjuhën angleze.
    </p>

    <p>
      <strong>2.7</strong> Brenda një muaji nga data e regjistrimit në programin e studimit në fjalë, Studenti shtetas i huaj duhet të dorëzojë edhe kopjen e aplikimit për marrjen e lejëqëndrimit në Republikën e Shqipërisë, ndërkohë që brenda tre muajve nga data e regjistrimit në programin e studimit në fjalë, ai duhet të dorëzojë kopjen e njehsuar me origjinalin të lejëqëndrimit në Republikën e Shqipërisë. Në rast mosdorëzimi të këtij dokumenti, Universiteti “Western Balkans” çregjistron Studentin shtetas të huaj. Kopja e njehsuar me origjinalin e lejëqëndrimit bëhet pjesë e dosjes personale të studentit.
    </p>



    <h2>Neni 3 / Kohëzgjatja e kontratës</h2>
    <p>
      <strong>3.1</strong> Kjo kontratë është e vlefshme gjatë gjithë kohëzgjatjes normale të studimeve siç përcaktohet në pikën 1.4 të kësaj kontrate. Kontrata hyn në fuqi në momentin e nënshkrimit të saj nga të dy palët dhe përfundon me mbarimin e kohëzgjatjes normale të studimeve siç përcaktohet në pikën 1.3 të kësaj kontrate, diplomimin e studentit ose kur realizohet një prej rasteve të parashikuara në nenin 8 të kësaj kontrate.
    </p>

    <p>
      <strong>3.2</strong> Në rast se studenti ka përfituar zbritje nga tarifa e shkollimit me anë të bursës ekselence që ofron Universiteti, studentit i aplikohet tarifa me zbritje sipas plotësimit të kritereve bazuar në vendimin e Bordit të Administrimit të Universitetit Western Balkans dhe pas nënshkrimit të marrëveshjes së bursës së ekselencës.
    </p>



    <h2>Neni 4 / Tarifa e shkollimit dhe tarifa të tjera</h2>
    <p><strong>4.1</strong> Tarifa për kohëzgjatjen normale të studimeve</p>

    <p><strong>4.1.1</strong> Tarifa vjetore e shkollimit është e barabartë me një shumë prej _____________ (.............) Euro<sup>1</sup>.</p>

    <p><strong>4.1.2</strong> Tarifa vjetore e shkollimit përcaktohet pas zbritjes së tarifës së shkollimit, sipas bursës ekselence të përfituar nga studenti në bazë të marrëveshjes së bursës ekselence, në masën (..............), në përputhje dhe me vendimet e autoriteteve kompetente të Universitetit.<br>
    <strong>Shënim:</strong><em> Studenti që përfiton bursë ekselence, e humbet të drejtën e përfitimit të bursës së ekselencës gjatë viteve të studimit nëse mesatarja e tij e përgjithshme vjetore zbret nën 8.5/10.</em></p>

    <p><strong>4.1.3</strong><em> Kësti i parë i tarifës vjetore të shkollimit duhet të paguhet në momentin e regjistrimit pranë Universitetit Western Balkans.</em></p>

    <p><strong>4.1.4</strong> Këstet e tarifës vjetore të shkollimit pas këstit të parë të vitit të parë të studimeve duhet të paguhen në javën e parë sipas muajve të përcaktuar në tabelën e mëposhtme 4.1.5.</p>

    <p>Pagesa e kësteve të tarifës së shkollimit do të kryhet nëpërmjet transaksionit bankar në llogaritë e Universitetit Western Balkans të cilat i vihen në dispozicion studentit.</p>

    <p><strong>4.1.5</strong> Tarifa vjetore e shkollimit paguhet në 4 (katër) këste (deri në 50% të pagesës në semester) të cilat janë si më poshtë:</p>

      <table class="info" align="center">
        <tr>
          <th>Kësti</th>
          <th>Shuma</th>
          {{-- <th>Sasia Euro</th> --}}
        </tr>
        <tr>
          <th colspan="2">Semestri I</th>
        </tr>
        <tr>
          <td>Tetor</td>
          <td>Euro</td>
          {{-- <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td> --}}
        </tr>
        <tr>
          <td>Dhjetor</td>
          <td>Euro</td>
          {{-- <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td> --}}
        </tr>
        <tr>
          <th colspan="2">Semestri II</th>
        </tr>
        <tr>
          <td>Mars</td>
          <td>Euro</td>
          {{-- <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td> --}}
        </tr>
        <tr>
          <td>Maj</td>
          <td>Euro</td>
          {{-- <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td> --}}
        </tr>
      </table>

    <p><strong>4.1.6</strong> Studenti që regjistrohet për herë të parë ka të drejtë të heqë dorë nga kontrata dhe t’i rimbursohet plotësisht tarifa e shkollimit e bërë për ndjekjen e orës së parë të mësimit ose shtatë ditë pas nënshkrimit të kontratës së studimit, cila prej këtyre datave të jetë më e vonshme.</p>

    <p><strong>4.1.7</strong> Studenti që nuk regjistrohet për herë të parë ka të drejtë të heqë dorë nga kontrata dhe t’i rimbursohet plotësisht pagesa për tarifën e shkollimit për semestrin përkatës e bërë deri në ditën e fundit të punës së javës së parë të semestrit në fjalë.</p>

    <p><strong>4.1.8</strong> Përveç rasteve të rregulluara nga pika 4.1.6 e kësaj kontrate, në rast të ndërprerjes së marrëdhënieve të studentit me Universitetin para diplomimit, për arsye të transferimit, ndërprerjes së studimeve ose përjashtimit për shkak të masës përkatëse disiplinore të dhënë nga organi kompetent i Universitetit, tarifat e shkollimit të paguara deri në atë moment janë të parimbursueshme. Në këtë rast, tarifa e shkollimit që do të paguhet nga Studenti do të jetë vetëm për semestrin e fundit që ka ndjekur ose është duke ndjekur Studenti.</p>

    {{-- <p style="padding-left:12px; padding-top:-15px;">_______________________</p>
    <p style="font-size:7px; text-align:justify; margin-left:20px; padding-top:-8px;">
      <sup>1</sup>Mbështetur në dispozitat e legjislacionit në fuqi në momentin e nënshkrimit të kësaj kontrate, 
      tarifat që kanë të bëjnë me arsimin e lartë në Republikën e Shqipërisë janë të përjashtuara 
      nga Tatimi i Vlerës së Shtuar (TVSH). Në rast se tarifat që kanë të bëjnë me arsimin e lartë 
      në Republikën e Shqipërisë i nënshtrohen pagesës së TVSH-së, Universiteti “Western Balkans” 
      rezervon të drejtën të pasqyrojë shumën e TVSH-së në tarifat në fjalë të cilat paguhen nga Studenti.
    </p> --}}

    <p><strong>4.2</strong> Tarifa e Aplikimit<br>
    Një Tarifë Aplikimi prej 300 Euro paguhet nga studentët që regjistrohen për herë të parë në një nga programet e studimit të ofruar nga Universiteti “Western Balkans” në momentin e aplikimit. Tarifa e Aplikimit është e parimbursueshme.</p>

    <p><strong>4.3</strong> Tarifa për kohëzgjatje shtesë të studimeve</p>

    <p><strong>4.3.1</strong> Në rast se Studenti ka të mbartura deri në tre lëndë, kalimi me sukses i të cilave i mundëson diplomimin, atij i lejohet t’i nënshtrohet vetëm një herë provimeve shtesë pa pagesë. Në rast se Studenti sërish rezulton i pasuksesshëm, atij i lejohet t’i nënshtrohet provimeve në fjalë më së shumti dy herë, kundrejt kryerjes së pagesës prej 100 Euro për provim.</p>

    <p><strong>4.3.2</strong> Në rast se në përfundim të kohëzgjatjes normale të studimeve të përcaktuar në pikën 1.3 të kësaj kontrate, Studenti nuk i përmbush kushtet për t’u diplomuar dhe atij i duhet të marrë për herë të parë ose jo një ose disa lëndë, kalimi me sukses i së cilës/cilave i mundëson diplomimin ose përfitimin e së drejtës për provime shtesë sipas pikës 4.3.1 të kësaj kontrate, ai kryen pagesën përkatëse të zgjatjes së studimeve me 50 Euro/kredit ECTS të lëndës/lëndëve në fjalë.</p>

    <p><strong>4.4</strong> Penalitet për vonesën e pagesës së tarifës së shkollimit<br>
    Në rast se studenti nuk paguan këstin e tarifës së shkollimit sipas afateve të përcaktuara, do t’i nënshtrohet penaliteteve duke i’u hequr e drejta për t’ju ofruar shërbim arsimor.</p>

    <p><strong>4.5</strong> Penaliteti për vonesën në regjistrimin e lëndëve<br>
    Në rast se Studenti nuk kryen regjistrimin e lëndëve për çdo semestër brenda periudhës së parashikuar në kalendarin akademik të vitit akademik përkatës, ai është i detyruar të paguajë penalitetin prej 50 Euro për çdo javë vonesë në kryerjen e regjistrimit të lëndëve.</p>

    <p><strong>4.6</strong> Penaliteti për moskryerjen e regjistrimit të lëndëve<br>
    Në rast se Studenti nuk kryen regjistrimin e lëndëve për një semestër, ai i nënshtrohet pagesës së një tarife të barabartë me tarifën për ngrirjen e studimeve për semestrin në fjalë para se të ketë mundësinë për të kryer regjistrimin e lëndëve për semestrin pasardhës ose për të tërhequr dokumentet në kuadër të çregjistrimit. Në rast se Studenti nuk kryen regjistrimin e lëndëve për dy ose më shumë semestra të njëpasnjëshëm, ai i nënshtrohet pagesës së një tarife të barabartë me tarifën për ngrirjen e studimeve për dy semestra para se të ketë mundësinë për të kryer regjistrimin e lëndëve për semestrin pasardhës ose për të tërhequr dokumentet në kuadër të çregjistrimit.</p>

    <p><strong>4.7</strong> Tarifa për ngrirjen e studimeve<br>
    Studenti të cilit i është miratuar ngrirja e studimeve nga ana e organit kompetent të Universitetit, përfiton nga ky status duke kryer pagesën e tarifës për ngrirjen e studimeve në bazë semestri, e cila është e barasvlefshme me 1/8 të tarifës vjetore normale të shkollimit që i aplikohet atij.</p>

    <p><strong>4.8</strong> Tarifa për tërheqjen e diplomës dhe të suplementit të diplomës<br>
    Pas përmbushjes së të gjithë kushteve për diplomim në programin e studimit ku është regjistruar, Studenti kryen tërheqjen e diplomës dhe të suplementit të diplomës kundrejt kryerjes së pagesës së tarifës prej 100 Euro.</p>

    <p><strong>4.9</strong> Tarifa të tjera<br>
    Tarifat e tjera për lëshimin e dokumenteve si dhe përfitimin nga shërbimet që ofron Universiteti Western Balkans, përfshirë edhe pjesëmarrjen në ceremoninë e diplomimit, janë të renditura në Shtojcën bashkëngjitur, e cila është pjesë integrale e kësaj kontrate.</p>

    <p><strong>4.10</strong> Mosshtimi i tarifave të tjera<br>
    Universiteti Western Balkans nuk do të shtojë asnjë tarifë tjetër, përveç rasteve të paparashikuara të cilat mund të vijnë si pasojë e ndryshimeve në kuadrin ligjor.
    </p>


    <h2>Neni 5 - Të drejtat dhe detyrimet e studentit</h2>
    <p><strong>5.1</strong> Studenti gëzon të gjitha të drejtat dhe detyrimet e përcaktuara në Ligjin nr. 80/2015, datë 22.07.2015 “Për arsimin e lartë dhe kërkimin shkencor në institucionet e arsimit të lartë në Republikën e Shqipërisë”, në Vendimin e Këshillit të Ministrave nr. 679, datë 10.11.2021, në Statutin dhe në Rregulloren Themelore të Universitetit “Western Balkans” si dhe në dispozitat ligjore dhe nënligjore në fuqi që kanë të bëjnë me arsimin e lartë në Republikën e Shqipërisë.</p>

    <p><strong>5.2</strong> Për pyetje të tjera në lidhje me kontratën, të cilat sipas studentit nuk janë trajtuar mjaftueshëm nga institucioni, ai mund t’i drejtohet instancave përkatëse pranë Ministrisë përgjegjëse për arsimin e lartë në Republikën e Shqipërisë (në datën e nënshkrimit të kontratës, kontaktet janë: Ministria e Arsimit dhe Sportit, Rr. e Durrësit, Nr. 23, Tiranë, Shqipëri, +355 4 2230198, www.arsimi.gov.al).</p>

    <p><strong>5.3</strong> Studenti ka të drejtë të ankohet për institucionin duke kontaktuar drejtpërdrejt instancat përkatëse pranë Ministrisë përgjegjëse për arsimin e lartë në Republikën e Shqipërisë duke telefonuar (në datën e nënshkrimit të kontratës, kontaktet janë +355 4 2230198) ose duke plotësuar letrën e ankesës që mund të shkarkohet në faqen e internetit (në datën e nënshkrimit të kontratës, kontaktet janë: www.arsimi.gov.al).</p>

    <p><strong>5.4</strong> Studenti është i detyruar të zbatojë të gjithë rregulloret dhe aktet juridike të Universitetit “Western Balkans” si dhe vendimet e autoriteteve dhe organeve drejtuese të Universitetit “Western Balkans”.</p>

    <p><strong>5.5</strong> Studenti është i detyruar të zbatojë të gjitha rregullat dhe procedurat përkatëse të parashikuara nga Universiteti Western Balkans, si dhe Guidën e Studentit, në lidhje me përzgjedhjen dhe regjistrimin e lëndëve, frekuentimin e programit të studimit, kreditet që duhet të marrë apo çështje të tjera të cilat nuk gjejnë rregullim të drejtpërdrejtë në këtë kontratë.</p>

    <p><strong>5.6</strong> Studenti mban përgjegjësinë për t’u informuar në lidhje me njoftimet dhe vendimet e organeve vendimmarrëse, autoriteteve dhe njësive të Universitetit, duke kontrolluar rregullisht adresën e e–mailit institucional që i jepet në momentin e regjistrimit në Universitetin “Western Balkans”.</p>


    <h2>Neni 6 – Të drejtat dhe detyrimet e Universitetit</h2>
    <p>Universiteti gëzon të gjitha të drejtat dhe detyrimet e përcaktuara në Ligjin nr. 80/2015, datë 22.07.2015 “Për arsimin e lartë dhe kërkimin shkencor në institucionet e arsimit të lartë në Republikën e Shqipërisë”, në Vendimin e Këshillit të Ministrave nr. 679, datë 10.11.2021, në Statutin dhe në Rregulloren Themelore të Universitetit “Western Balkans” si dhe në dispozitat ligjore dhe nënligjore në fuqi që kanë të bëjnë me arsimin e lartë në Republikën e Shqipërisë.</p>


    <h2>Neni 7 – Mbrojtja e të dhënave personale të studentit</h2>
    <p><strong>7.1</strong> Universiteti Western Balkans mbron të dhënat personale të Studentit në përputhje me përcaktimet e legjislacionit në fuqi.</p>

    <p><strong>7.2</strong> Në materialet pamore, Universiteti Western Balkans i përdor imazhet e studentëve me qëllim të publikimit të lajmeve ose dhënies së informacionit, vetëm në një kontekst pozitiv, i cili nuk është fyes, degradues apo joetik për studentët. Në lidhje me materialet pamore të përdorura për të reklamuar shërbimet dhe produktet e Universitetit Western Balkans, ku fytyra e Studentit tregohet në një mënyrë të tillë që është lehtësisht e dallueshme, kërkohet miratimi paraprak i Studentit.</p>


    <h2>Neni 8 – Sigurimi i Studentit</h2>
    <p>Universiteti Western Balkans angazhohet të sigurojë studentin për të gjithë kohëzgjatjen e programit të studimeve, për riskun e ndërprerjes së veprimtarisë mësimore apo risqe të tjera që cënojnë vijueshmërinë e procesit arsimor, pa kosto shtesë për studentin.</p>


    <h2>Neni 9 - Zgjidhja e kontratës</h2>
    <p><strong>9.1</strong> Zgjidhet në mënyrë automatike me përfundimin e afatit të saj.</p>
    <p><strong>9.2</strong> Zgjidhet atëherë kur Studenti i paraqet kërkesë me shkrim organit kompetent për ndërprerjen e studimeve si dhe vërteton se nuk ka detyrime ndaj Universitetit.</p>
    <p><strong>9.3</strong> Zgjidhet kur Studenti është larguar me vendim të organit kompetent të Universitetit, në rast të shkeljeve të dispozitave përkatëse të Kodit të Etikës së Studentit të cilat parashikojnë masë disiplinore me shkëputje të marrëdhënieve me Universitetin.</p>
    <p><strong>9.4</strong> Zgjidhet me diplomimin dhe tërheqjen e diplomës nga ana e Studentit.</p>



    <h2>Neni 10 - Dispozita të fundit</h2>
    <p>
      <strong>10.1</strong> Çdo mosmarrëveshje që mund të lind midis palëve në lidhje me 
      zbatimin apo interpretimin e dispozitave të kësaj kontrate duhet të zgjidhet me mirëkuptim 
      ndërmjet tyre, në të kundërt Gjykata e Shkallës së Parë Tiranë është kompetente për 
      zgjidhjen e mosmarrëveshjes.
    </p>

    <p>
      <strong>10.2</strong> Kontrata në fjalë hartohet në Tiranë, në tre kopje origjinale 
      në gjuhën shqipe, dy kopje për Institucionin dhe një për Studentin. 
    </p>

    <p>
     <strong> Universiteti “Western Balkans” </strong>
    </p>

    <br><br><br>

    <p>
      <strong>Axhire Bulku</strong><br>
      Përgjegjësi i Zyrës së Sekretarisë Mësimore
    </p>

    <br><br><br>

    <p>
      <strong>Studenti:</strong><br>
      Unë deklaroj se e kuptoj që kjo kontratë është e detyrueshme. Nënshkrimi im i mëposhtëm 
      dëshmon se unë e kam lexuar, kam kuptuar dhe kam rënë dakord mbi të drejtat dhe 
      përgjegjësitë e palëve në kontratë, si dhe që rregullat e ndërprerjes së kontratës dhe të 
      rimbursimit më janë shpjeguar më së miri.
    </p>

    <p>
      Unë deklaroj që marr përsipër ruajtjen e konfidencialitetit të kësaj kontrate.<br>
      Unë deklaroj se nuk jam regjistruar dhe nuk jam duke ndjekur asnjë program tjetër studimi 
      në institucion tjetër të arsimit të lartë, njëkohësisht.
    </p>

    <p>
      .................................................................................................. (Emër Mbiemër / Nënshkrim)
    </p>

  </div>
</body>

</html>
