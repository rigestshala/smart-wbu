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

    <h2>KONTRATË STUDIMI</h2>


    <p>Sot mё datё <strong>{{ $student->reg_date->format('d.m.Y') }}</strong> lidhet kjo kontratë studimi dypalëshe ndërmjet:</p>

    {{-- <p>Kolegjit Universitar “Bedёr”, administruar nga Fondacioni “Hafiz Ali Korça”, me numër
      identifikimi të personit të tatueshëm L72003451N, e miratuar me VKM. nr. 286, datë
      06.04.2011 (i ndryshuar), i përfaqësuar nga znj. Bismiljana Demaj (me nr. ID J65314101D), me urdhër delegim kompetencash
      nr. prot. 220, datë 30.08.2022, i nënshkruar nga administratori i Kolegjit Universitar “Bedër”,
      me zotёsi tё plotё juridike dhe pёr tё vepruar, i cili kёtu e mё poshtё do tё
      quhet Kolegji Universitar;</p> --}}

    <p> Kolegjit Universitar “Bedёr”, administruar nga Fondacioni “Hafiz Ali Korça”, me numër identifikimi të
        personit të tatueshëm L72003451N, e miratuar me VKM. nr. 286, datë 06.04.2011 (i ndryshuar), i përfaqësuar nga
        znj. Ornela KOLA, administrator i Kolegjit Universitar “Bedër” ose personi i autorizuar prej tij, znj. Bismiljana
        Demaj (me nr. ID J65314101D), me shkresën nr. prot. 222, datë 23.08.2023, me zotёsi tё plotё juridike dhe pёr tё
        vepruar, i cili kёtu e mё poshtё do tё quhet Kolegji Universitar; </p>

    <p>dhe</p>

    <p>
        Z/Znj. <strong>{{ $student->fullname}}</strong>, i biri/e bija, i/e <strong>{{ $student->father_name }}</strong>, 
        i/e datëlindjes <strong>{{ $student->birthdate->format('d.m.Y') }}</strong>, 
        lindur në <strong>{{ $student->birthplace_city }} - {{ $student->birthplaceCountry->name_sh ? $student->birthplaceCountry->name_sh : $student->birthplaceCountry->name }}</strong> dhe 
        banues/banuese në <strong>{{ $student->family_address_city }} - {{ $student->familyCountry->name_sh ? $student->familyCountry->name_sh : $student->familyCountry->name }}</strong>, 
        me shtetësi <strong>{{ $student->gender ? $student->nationality->nationality_male_sh : $student->nationality->nationality_female_sh }}</strong>, 
        i/e identifikuar me ID nr. <strong>{{ $student->id_personal_number }}</strong> me zotёsi tё plotё juridike dhe pёr tё vepruar, 
        i cili/e cila këtu e më poshtë do të quhet <em>Studenti</em>.
    </p>

    <p>
      Studenti ka fituar të drejtën për të filluar studimet e nivelit të {{ $student->studyProgram->qualification_level }}
      sipas Kornizës Shqiptare të Kualifikimeve (KSHK), pranë 
      <strong>{{ preg_replace("/Fakulteti i/", "Fakultetit të", $student->studyProgram->department->faculty->name) }}
      </strong> programi <strong>{{ $student->studyProgram->name }}</strong>.
    </p>

    <h2>Neni 1 / Baza e kontratës</h2>

    <p>Kjo kontratë mbështetet nё ligjin nr. 7850, datë 29.07.1994 “Kodi Civil i RSH”, (i ndryshuar),
      ligjit nr. 80/2015 “Për arsimin e lartë dhe kërkimin shkencor në institucionet e arsimit të lartë
      në Republikën e Shqipërisë”, në licencën e dhёnё me VKM nr.286, datë 06.04.2011 (i
      ndryshuar), nё dispozitat ligjore dhe nёnligjore nё fuqi qё kanё tё bёjnё me arsimin e lartё
      jopublik nё RSH si dhe nё statutin e miratuar nga Ministria e Arsimit, Sportit dhe Rinisë
      (MASR) dhe rregulloren e brendshme tё Kolegjit Universitar.</p>

    <h2>Neni 2 / Objekti i kontratës</h2>

    <p>Zhvillimi me cilësi të lartë i programeve mësimore,
      të miratuara nga MASR, krijimi i të gjitha kushteve të nevojshme për aplikimin e programeve
      të studimeve të larta dhe përfitimit të tyre nga ana e Studentit.</p>

    <h2>Neni 3 / Dokumentet e regjistrimit</h2>

    <p>Studenti është i detyruar të paraqesë gjatë periudhës së studimeve të gjitha dokumentet e
      kërkuara nga Kolegji Universitar.<br>
      Dokumentet e regjistrimit janë të parashikuara në aneksin 1, bashkëlidhur kësaj kontrate
      (Lista e dokumenteve).</p>

    <h2>Neni 4 / Afati i kontratës</h2>

    {{-- {{ $student->academic_year->name }} --}}
    <p>Kjo kontratë lidhet në vitin akademik <strong>2023-2024</strong> dhe ka një kohëzgjatje <strong>normale</strong> prej 
        {{ (strpos($student->studyProgram->name, 'Program 2-Vjeçar') !== false || strpos($student->studyProgram->name, 'Profili Mësues') !== false) ? '2 (dy)' : ((strpos($student->studyProgram->name, 'Integruar')!==false) ? '5 (pesë)' : '3 (tre)') }}
      vite akademike. Në rast se studenti nuk i përfundon studimet brenda kohëzgjatjes normale të
      studimeve atëherë kjo kontratë zgjatet në mënyrë të heshtur nga palët për çdo vit shtesë
      akademik dhe do të aplikohen tarifat sipas aneksit 4, bashkëlidhur kontratës.</p>

    <p>Kjo kontratë hyn në fuqi në momentin e nënshkrimit nga palët dhe përfundon me diplomimin
      e studentit ose kur realizohet një prej rasteve të përcaktuara në nenin 9. Mënyra e kryerjes së
      pagesës dhe afatet kryhen në bazë të kushteve të përcaktuara nga Bordi i Administrimit të
      Kolegjit Universitar.</p>

    <h2>Neni 5 / Kohëzgjatja e studimeve</h2>

    <p>
        <strong>5.1</strong> Programi i studimit, ka një kohëzgjatje normale prej 
        {{ (strpos($student->studyProgram->name, 'Program 2-Vjeçar') !== false || strpos($student->studyProgram->name, 'Profili Mësues') !== false) ? '2 (dy)' : ((strpos($student->studyProgram->name, 'Integruar') !== false) ? '5 (pesë)' : '3 (tre)') }}
        me kohë të plotë dhe realizohet me një total prej 
        {{ $student->studyProgram->ects_total }}
        kreditesh europiane ECTS, sipas planit
        mësimor bashkëlidhur (aneksi 2).
    </p>

        <p><strong>5.2</strong> Në përfundim të programit të studimit
        lëshohet diplomë <strong>{{ $student->studyProgram->name }}</strong>.</p>

      <p><strong>5.3</strong> Studenti është i detyruar të përmbushë, brenda
        {{ (strpos($student->studyProgram->name, 'Program 2-Vjeçar') !== false || strpos($student->studyProgram->name, 'Profili Mësues') !== false) ? '4' : ((strpos($student->studyProgram->name, 'Integruar') !== false) ? '10' : '6') }}
        vitesh nga data e regjistrimit, të gjitha detyrimet që i mundësojnë diplomimin në programin e studimit.
      </p>

      <p><strong>5.4</strong> Viti akademik organizohet në dy semestra, të përbëra nga 16 javë. Në raste të nevojshme,
        kohëzgjatja e semestrit mund të shtyhet nga Senati Akademik i Kolegjit Universitar.</p>

      <h2>Neni 6 / Tarifa e studimeve</h2>

      <p>Tarifat për kohëzgjatjen normale të studimeve, me përjashtim të rasteve të parashikuara në
        nenin 7 të kësaj kontrate, do të jenë si më poshtë:<br>
        <strong>6.1</strong> Tarifa e plotë vjetore e studimeve është në vleftën prej

        @php
            $official_amount = $student->studyProgram->fee->fee;
                                    
            $euro_value =  $official_amount;
            if ($euro_value == 1500) {
            $lek_value = 180000;
            } else if ($euro_value == 1750) {
            $lek_value = 230000;
            } else if ($euro_value == 2000) {
            $lek_value = 240000;
            } else if ($euro_value == 2200) {
            $lek_value = 264000;
            }

            $final_euro_value = $euro_value * (100 - $student->scholarship_percent) / 100;
            $final_lek_value = $lek_value * (100 - $student->scholarship_percent) / 100;

            if($final_euro_value - 1000 > 0 && $final_euro_value - 1000 < 10 ) { $final_euro_value = 1000; }
        
        @endphp

        <strong>{{ number_format($lek_value, 2) }}</strong> lekë ose <strong>{{ number_format($euro_value, 2) }}</strong> euro.<br>
        <strong>6.2</strong> Studenti, bazuar në rregulloren e Kolegjit Universitar “Për zbritjen e tarifës së studimit”
        dhe/ose marrëveshjes së bursës, ka përfituar zbritjen e tarifës vjetore të studimit në masën
        <strong>{{ $student->scholarship_percent }}%</strong>
        @if ($student->scholarship)
          @php  
              if (strpos($student->scholarship->name, '|') !== false) {
                  // Remove "YYYY-YYYY | " from the beginning of the string
                  $scholarshipName = preg_replace('/^\d{4}-\d{4} \| /', '', $student->scholarship->name);
              
                  // Remove "(x%)" from the end of the string
                  $scholarshipName = preg_replace('/\s\(\d+%\) -/', ' -', $scholarshipName);
              }elseif (strpos($student->scholarship->name, 'Bursë Institucionale') !== false)  {
                // Remove repeated name in scholarship name
                $scholarshipName = str_replace('Bursë Institucionale - ', '', $student->scholarship->name);
                $scholarshipName = trim(preg_replace('/\s+/', ' ', $scholarshipName));
              }else {
                $scholarshipName = $student->scholarship->name;
              }
          @endphp
          ({{ $scholarshipName }})
        @endif
        <br>
        <strong>6.3</strong> Në momentin e regjistrimit në Kolegjin Universitar, studenti duhet të paguajë tarifën e
        regjistrimit, sipas aneksit 4, e cila paguhet vetëm një herë gjatë gjithë kohës së studimeve.<br>
        <strong>6.4</strong> Në rast se studenti ka përfituar zbritje të pagesës së studimit, në përputhje me rregulloren
        e Kolegjit Universitar “Për zbritjen e tarifës së studimit”, atëherë tarifa e tij e plotë vjetore do
        të përcaktohet pas kësaj zbritjeje.<br>
        <strong>6.5</strong> Studenti humbet të drejtën e zbritjes nga tarifa e studimit, nëse mesatarja e përgjithshme
        e tij bie nën parashikimet e rregullores “Për zbritjen e tarifës së studimit” dhe/ose
        marrëveshjes së bursës, si dhe për shkaqet e tjera të parashikuara në rregulloren “Për zbritjen
        e tarifës së studimit”.<br>
        <strong>6.6</strong> Tarifa e plotë vjetore për vitin e parë akademik të regjistrimit paguhet në 4 (katër) këste
        (deri në 50% të pagesës në semestër) të cilat janë si më poshtë:</p>

      <table class="info" align="center">
        <tr>
          <th>Kësti</th>
          <th>Sasia Lekë</th>
          <th>Sasia Euro</th>
        </tr>
        <tr>
          <th colspan="3">Semestri I</th>
        </tr>
        <tr>
          <td>Tetor</td>
          <td>{{ number_format(($final_lek_value / 4), 2) }} Lekë</td>
          <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td>
        </tr>
        <tr>
          <td>Dhjetor</td>
          <td>{{ number_format(($final_lek_value / 4), 2) }} Lekë</td>
          <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td>
        </tr>
        <tr>
          <th colspan="3">Semestri II</th>
        </tr>
        <tr>
          <td>Mars</td>
          <td>{{ number_format(($final_lek_value / 4), 2) }} Lekë</td>
          <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td>
        </tr>
        <tr>
          <td>Maj</td>
          <td>{{ number_format(($final_lek_value / 4), 2) }} Lekë</td>
          <td>{{ number_format(($final_euro_value / 4), 2) }} Euro</td>
        </tr>
      </table>

      <p>

        <strong>6.7</strong> Tarifa e shkollimit për vitet pasardhëse të studimit paguhet në bazë të kalendarit akademik
        të vitit përkatës, i miratuar nga Senati Akademik i Kolegjit Universitar.<br>
        <strong>6.8</strong> Përveç rasteve të rregulluara nga neni 7.2, në rast të shkëputjes së marrëdhënieve të
        studentit me Kolegjin Universitar para diplomimit, tarifat e studimeve të paguara deri në atë
        moment për shërbimet e papërfituara janë të rimbursueshme.<br>
        <strong>6.9</strong> Studenti ka të drejtë të heqë dorë nga kontrata dhe t’i rimbursohen plotësisht pagesat e
        bëra pas ndjekjes së orës së parë të mësimit ose shtatë ditë pas nënshkrimit të kontratës së
        studimit, cila prej këtyre datave të jetë më e vonshme.<br>
        <strong>6.10</strong> Në rast se studenti paguan tarifën e studimit për 
          {{ (strpos($student->studyProgram->name, 'Program 2-Vjeçar') !== false || strpos($student->studyProgram->name, 'Profili Mësues') !== false) ? 'dy' : ((strpos($student->studyProgram->name, 'Integruar') !== false)?'pesë':'tre') }}
        vite, janë të parimbursueshme ato
        tarifa studimi, për të cilat studenti e ka marrë shërbimin dhe jo ato tarifa për të cilat ende nuk
        ka filluar të jepet shërbimi nga institucioni dhe që bien ndesh me pikën 6.9.
      </p>

      <h2>Neni 7 / Penalitetet</h2>
      <h3><strong>7.1</strong> Penalitete për studentin:</h3>

      <p>
        <ol type="a">
          <li>Në rast se studenti zgjat afatin e studimeve akademike, atëherë atij i humb e drejta e
            zbritjes që ka përfituar në bazë të rregullores së zbritjes së pagesave.</li>
          <li>Nëse studenti nuk kryen regjistrimin e lëndëve në afatin e përcaktuar në kalendarin
            akademik, atëherë ai do të ketë penalitet vonese, sipas aneksit 4. Në të gjitha rastet
            regjistrimi i lëndëve duhet të bëhet jo më vonë se 10 (dhjetë) ditë pas kalimit të afatit
            të përcaktuar në kalendarin akademik.</li>
          <li> Nëse studenti nuk kryen regjistrimin e lëndëve semestrale, atëherë ai do të paguajë
            penalitetet, sipas aneksit 4.</li>
        </ol>
      </p>

      <h3><strong>7.2</strong> Penalitete për Kolegjin Universitar:</h3>

      <p>Në rast se Kolegjit Universitar i pezullohet licenca apo i mbyllet programi i studimit, për
        shkak të mosplotësimit të kritereve ligjore apo kritereve të parashikuara për sigurimin e
        cilësisë, Kolegji Universitar ka detyrimin për të ndërmarrë masat e duhura për rimbursimin e
        studentëve dhe transferimin e tyre në institucione të tjera të arsimit të lartë, që ofrojnë të
        njëjtat programe studimi.</p>

      <h2>Neni 8 / Të drejtat dhe detyrimet e palëve</h2>

      <h3>Kolegji Universitar:</h3>

      <p><strong>8.1</strong> Kolegji Universitar, si një nga palët kontraktore, ka të drejtat dhe detyrimet e mëposhtme duke ofruar:<br />
        <ol type="a">
          <li>Shërbimin sa më cilësor të mësimdhënies në nivele universitare, të mbështetur në
            metodat bashkëkohore dhe standardet europiane.</li>

          <li>Stafin pedagogjik akademik më të avancuar, të seleksionuar mbi bazën e titujve dhe
            gradave shkencore.</li>

          <li>Aktet dhe rregulloret e funksionimit të brendshëm të procesit mësimor të tilla, si:
            rregullore, kodet e etikës, sjelljes e veshjes, e të tjera, të cilat janë të detyrueshme për
            t’u zbatuar nga Studenti.</li>

          <li>Mjedise komode të pajisura me ndriçim dhe ngrohjen e nevojshme, të cilat do të jenë
            në shërbim të Studentit për mbarëvajtjen e procesit mësimor, të tilla, si: salla
            leksionesh, salla seminaresh, ambiente për workshop-e, bibliotekë etj.</li>

          <li>Materiale didaktike, libra e tekste mësimore të nevojshme për procesin mësimor
            kundrejt një pagese, duke siguruar që çdo lëndë e kurs të jenë të mbuluara me
            materiale teorike e libra ushtrimesh, rast pas rasti.</li>

          <li>Shërbimin e bibliotekës dhe atë të internetit pa shpërblim për studentët në ambientet e
            përcaktuara.</li>

          <li>Mbështetjen e këshillit të studentëve dhe, sipas rastit, financimin e veprimtarisë së tij.</li>

          <li>Kolegji Universitar “Bedër” siguron Studentin në një shoqëri sigurimi, për të gjithë
            kohëzgjatjen e parashikuar të studimeve, për risqe të ndërprerjes së veprimtarisë apo
            risqe të tjera, pas daljes së direktivave nga ministritë përgjegjëse.</li>

          <li>Kolegji Universitar “Bedër” ka të drejtë të përdorë dhe të publikojë imazhe të
            studentëve dhe ka detyrimin t’i përdorë vetëm brenda misionit të tij.</li>

          <li>Kolegji Universitar “Bedër” ruan të dhënat personale të studentëve në bazë të
            legjislacionit në fuqi. Të gjitha proceset e ruajtjes dhe përpunimit të të dhënave
            personale të studentëve kryhen bazuar në parimin e konfidencialitetit dhe në përputhje
            me kërkesat e legjislacionit për mbrojtjen e të dhënave personale.</li>

        </ol>

        <h3>Studenti:</h3>

        <p><strong>8.2</strong> Studenti gëzon të drejtat dhe detyrimet e mëposhtme:<br>
          <ol type="a">

            <li>Studenti gëzon të gjitha të drejtat dhe detyrimet e përcaktuara sipas ligjit nr. 80/2015
              “Për arsimin e lartë dhe kërkimin shkencor në institucionet e arsimit të lartë në
              Republikën e Shqipërisë”, në VKM nr.286, datë 06.4.2011, (i ndryshuar), nё statutin
              dhe rregulloren e brendshme tё Kolegjit Universitar, si edhe nё dispozitat ligjore dhe
              nёnligjore nё fuqi për arsimin e lartё privat nё Republikёn e Shqipёrisё.</li>

            <li>Studenti ka të drejtë të njihet me kartën e performancës së shkollës dhe ta pranojë atë
              si pjesë të kësaj kontrate, nëpërmjet nënshkrimit të saj.</li>

            <li>Studenti detyrohet të zbatojë të gjitha rregullat dhe procedurat përkatëse në lidhje me zgjedhjen e
              lëndëve, frekuentimin e programit mësimor, kreditë që duhet të marrë apo çështje të
              tjera, në lidhje me procesin mësimor, të papërcaktuara shprehimisht në këtë kontratë.
              Studenti njihet në momentin e nënshkrimit të kësaj marrëveshjeje me “Rregulloren e
              studimeve dhe provimeve” të Kolegjit Universitar.</li>

            <li>Studenti ka të drejtë të kërkojë me shkrim mospublikimin e imazhit të tij për qëllime
              marketingu.</li>

            <li>Në fillim të çdo semestri, Studenti duhet të kryejë regjistrimin dhe të bëjë zgjedhjen e
              lëndëve në sistemin e brendshëm elektronik.</li>

            <li>Studentëve, të cilët në prag të diplomimit kanë jo më shumë se tre lëndë jokaluese, u
              jepet e drejta të aplikojnë për provimet shtesë, por jo më shumë se tre lëndë në të cilat
              kanë marrë notë jokaluese në përfundim të atij semestri. Në këtë rast nota e marrë në
              provim zëvendëson notën e marrë më parë.</li>

            <li>Për pyetje të tjera në lidhje me kontratën, të cilat sipas Studentit nuk janë trajtuar
              mjaftueshëm nga institucioni, mund t’u drejtohen instancave përgjegjëse pranë
              Ministrisë së Arsimit, Sportit dhe Rinisë, në faqen www.arsimi.gov.al.</li>

            <li>Studenti ka të drejtë të ankohet për institucionin, duke kontaktuar direkt instancat
              përgjegjëse pranë MASR.</li>
          </ol>

          <h2>Neni 9 / Zgjidhja e kontratës</h2>

          <p>Kontrata do tё zgjidhet në rastet e mёposhtme:<br>
            <ol type="a">
              <li>Zgjidhje e njёanshme nga ana e studentit:<br>
                <strong>9.1</strong> nё mёnyrё automatike me pёrfundimin e ciklit akademik të studimeve dhe marrjen e
                diplomës dhe/ose certifikatës nga Studenti, që i përket realizimit të objektit për të cilin kjo
                Kontratë është lidhur;<br>
                <strong>9.2</strong> atёherё kur studenti i paraqet kёrkesё me shkrim organit kompetent, pёr shkёputjen nga
                Kolegji Universitar. Me heqjen dorë nga Kontrata (çregjistrimi), Studenti duhet të depozitojë
                një kërkesë me shkrim. Nëse kërkesa me shkrim është bërë pasi semestri ka filluar Kolegji
                Universitar do t’i kthejë Studentit shumën dhe tarifën e shkollimit për semestrat pasardhëse
                akademike, nëse janë paguar, si dhe do të mbajë tarifën prej 100 (njëqind) euro si
                dëmshpërblim për prishjen e njëanshme të Kontratës nga Studenti para afatit;<br>
                <strong>9.3</strong> me vendim nga Rektorati, kur studenti ka tejkaluar periudhёn maksimale tё studimeve nё
                njё program;<br>
                <strong>9.4</strong> kur studenti ёshtё larguar me vendim tё Këshillit të Etikës nё rast tё shkeljeve tё
                dispozitave pёrkatёse tё rregullores së disiplinës së studentëve;<br>
                <strong>9.5</strong> kur studenti nuk përtërin regjistrimin për 
                  {{ (strpos($student->studyProgram->name, 'Program 2-Vjeçar') !== false || strpos($student->studyProgram->name, 'Profili Mësues') !== false) ? 'tre' : ((strpos($student->studyProgram->name, 'Integruar') !== false) ? 'katër' : 'katër') }}
                 semestra të njëpasnjëshëm.
                <br><br>
                Në rastin kur Studenti ka detyrime financiare ndaj Kolegjit Universitar, kryerja e pagesave të
                papaguara (të prapambetura), sipas kësaj Kontrate, është kusht i domosdoshëm për
                përfundimin e kontratës dhe pajisjen e Studentit me dokumentacionin përkatës nga Kolegji
                Universitar (diplomë, listë notash, vërtetim etj.).
                <br><br>
                Pas përfundimit të Kontratës, Studenti është i detyruar t’i kthejë Kolegjit Universitar gjithçka
                që është pronë e Kolegjit Universitar në disponim të tij.
                <br><br>
                Në rast të përfundimit të kësaj Kontrate, në respektim të parashikimeve të mësipërme, Kolegji
                Universitar përjashtohet nga përgjegjësia për dëme që mund t’i shkaktohen Studentit, si
                rrjedhojë e përfundimit të Kontratës;
              </li>
              <li>
                Zgjidhja e njëanshme e Kontratës për shkaqe të arsyeshme nga ana e Kolegjit Universitar:<br>
                <strong>9.6</strong> Në rast të mosplotësimit nga Studenti të dokumentacionit të kërkuar për regjistrimin
                brenda afatit të kërkuar;<br>
                <strong>9.7</strong> Në rastet kur Studenti brenda 1 (një) viti nga data e lidhjes së Kontratës nuk ka shlyer
                asnjë detyrim financiar;<br>
                <strong>9.8</strong> Me përfundimin e afatit maksimal të studimeve konform ligjit nr.80/2015 dhe rregullores
                së Kolegjit Universitar.
                <br><br>
                Palët kanë të drejtë për prishje të njëanshme të kontratës pas fillimit të vitit të parë akademik.
                <br><br>
                Në rast pamundësie për të përfituar nga programi i studimit, palët diskutojnë termat e
                kontratës, ose e zgjidhin atë.
                <br><br>
                Afati i rimbursimit nga Kolegji Universitar të pagesës është 120 (njëqind e njëzet) ditë nga
                data e bërjes së kërkesës për heqjen dorë nga Kontrata.
              </li>
            </ol>

            <h2>Neni 10 / Dispozita të fundit</h2>

            <p>
              <strong>10.1</strong> Çdo mosmarrëveshje që mund të lindë midis palëve, në lidhje me zbatimin apo
              interpretimin e dispozitave të kësaj kontrate, duhet të zgjidhet me mirëkuptim ndërmjet tyre,
              në të kundërt Gjykata e Shkallës së Parë, Tiranë është kompetente për zgjidhjen e
              mosmarrëveshjes.<br>
              <strong>10.2</strong> Për të gjitha ato çështje, të cilat nuk janë parashikuar në kontratë do të zbatohen nenet e
              Kodit Civil të Republikës së Shqipërisë.<br>
              <strong>10.3</strong> Kjo kontratë hartohet në Tiranë, në dy kopje origjinale dhe autentike në gjuhën shqipe,
              një për zyrën e sekretarisë mësimore dhe një për studentin.<br>
              <strong>10.4</strong> Kjo kontratë mund të ripërsëritet në rast se Ministria përgjegjëse e Arsimit dhe Financës
              nxjerrin udhëzime të cilat mund të prekin elementet e kontratës dhe formës së saj, pa cenuar
              elementet thelbësore të kësaj kontrate.<br>
              <strong>10.5</strong> Kjo kontratë shoqërohet me dokumentin e performancës së Kolegjit Universitar (Aneksi
              3).<br>
              <strong>10.6</strong>. Rregullorja e Kolegjit Universitar, rregullorja e programit të studimit përkatës, Kodi i
              Etikës, me të gjitha ndryshimet që mund t’iu bëhen, publikohen në faqen zyrtare të internetit
              të Kolegjit Universitar “Bedër” dhe i njoftohen Studentit dhe janë pjesë integrale e kësaj
              Kontrate.<br>
              <strong>10.7</strong> Ndryshimi i përcaktimeve të rregullores, i realizuar sipas procedurave të përcaktuara në
              Statut dhe në ligjin për arsimin e lartë dhe kërkimin shkencor në institucionet e arsimit të lartë
              në Republikën e Shqipërisë, nuk konsiderohet ndryshim i kushteve të kontratës.
            </p>

            <br />

            {{-- <p text-align="justify"><strong>Kolegji Universitar “Bedër”</strong> përfaqësuar nga znj. Bismiljana Demaj me autorizim të posaçëm nga
              Administratori i Institucionit:</p><br> --}}

            <p text-align="justify"><strong>Kolegji Universitar “Bedër”</strong> përfaqësuar nga Administratori i Kolegjit Universitar “Bedër” ose personi i autorizuar
              prej tij.</p><br><br>

            <p>....................................................................................................... (Emër, Mbiemër, Firmë)</p>
            <br>
            <p text-align="justify"><strong>Studenti:</strong>
              Deklaroj që nuk jam regjistruar dhe nuk ndjek asnjë program tjetër studimi njëkohësisht, në
              institucione të tjera të arsimit të lartë.
              Unë deklaroj se e kuptoj që kjo kontratë është e detyrueshme. Nënshkrimi im i mëposhtëm
              dëshmon se unë e kam lexuar, e kam kuptuar dhe kam rënë dakord mbi të drejtat dhe
              përgjegjësitë e mia, si dhe rregullat e ndërprerjes së kontratës dhe të rimbursimit më janë
              shpjeguar më së miri.
              Gjithashtu, deklaroj që marr përsipër të ruaj konfidencialitetin e kontratës.
            </p><br><br>

            <p>....................................................................................................... (Emër, Mbiemër, Firmë, Data)</p>


  </div>
</body>

</html>
