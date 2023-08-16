<style>
  #backpage-container{
    margin-top: 3cm;
    margin-bottom: 2mm;
    margin-left: 5mm;
    margin-right: 5mm;
    font-family: Helvetica;

    padding-top: 3cm;
    padding-bottom: 2mm;
    padding-left: 5mm;
    padding-right: 5mm;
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

<div id="backpage-container" style="margin: 3cm 5mm 2mm 5mm;">
  <h1 class="text-center font-bold">SHPJEGIM TRANSKRIPTI</h1>

  <columns column-count="2" vAlign="justify" column-gap="4">

  <h2>Licensimi dhe Akreditimi</h2>
  <p>Kolegji Universitar &quot;Bedër&quot; është liçensuar me vendim të Këshillit të
    Ministrave të Shqipërisë, Nr.286 datë 06.04.2011 dhe është akredituar
    institucionalisht me urdhër të Ministrit të Arsimit nr. 223, datë 04.06.2013.</p>
  <h2>Kalendari Akademik</h2>
  <p>Kolegji Universitar &quot;Bedër&quot; vepron mbi një kalendar të ndarë në 2 semestra, vjeshtë dhe pranverë. Secili i përbërë nga katërmbëdhjetë javë mësim, një javë për provimet gjysmë finale dhe një javë për provimet finale. Sesioni i provimeve vere: ofrohet kur çmohet e arsyeshme/nevojshme bazuar në kushtet e përcaktuara nga Senati akademik.</p>
  <h2>Kodi I Lëndëve</h2>
  <p>Kodi i lëndëve tregon nivelet e studentëve për të cilët kurset janë kryesisht të destinuara.<br>
  100-199 Lëndë kryesisht për Programet Bachelor – Viti i parë i studimeve<br>
  200-299 Lëndë kryesisht për Programet Bachelor – Viti i dytë i studimeve<br>
  300-399 Lëndë kryesisht për Programet Bachelor – Viti i tretë i studimeve<br>
  400-599 Lëndë kryesisht për Programet Master<br>
  </p>

  <columnbreak />

  <h2>Kreditet dhe Ects</h2>
  <p>
    Vlera e krediteve për një lënde është në raport me orët e leksioneve apo ato laboratorike.
    Vlera e krediteve të një lënde përbëhet nga shuma e të gjithë orëve javore të leksioneve teorike javore ose sa gjysma e orëve javore laboratorike.<br><br>
    ECTS përcakton të gjithë punën semestrale të studentit. Bazuar në Kartën e Bolonjës një ECTS është e barabartë me njëzet e pesë orë në total të zhvilluara çdo javë gjatë gjithë semestrit.<br><br>
    Në fund të çdo semestri janë të shënuara shtatë vlera numerike. Lexuar nga e majta në të djathtë: Sem: Semester, Crd.Att: Kreditet e Ndjekura, Crd.Comp: Kreditet e Plotësuara, ECTS Att: ECTS e Ndjekura, ECTS.Comp: ECTS e Plotësuara, MES: Nota mesatare sipas sistemit shqiptar të vlerësimit, GPA: Nota mesatare, CGPA: Nota mesatare e përgjithshme.</p>

  <h2>Programi I Studimeve</h2>

  @if($progType == 'bachelor')
  <p>Programet e ciklit të parë të studimit organizohen me jo më pak se 180 kredite ECTS, me kohëzgjatje normale 3 vite akademike.</p>
  @elseif($progType == 'bachelor_pro')
  <p>Programet e studimit me karakter profesional (short cycle) organizohen me jo më pak se 60 ose 120 kredite ECTS,
    respektivisht me kohëzgjatje normale 1 ose 2 vite akademike.</p>
  @elseif($progType == 'master_sci')
  <p>Programet Master i shkencave realizohen me jo më pak se 120 kredite ECTS, me kohëzgjatje normale 2 vite akademike.</p>
  @elseif($progType == 'master_pro')
  <p>Programet Master profesional organizohen me 60 ose 120 kredite ECTS, me kohëzgjatje normale, respektivisht 1 ose 2 vite akademike.</p>
  @elseif($progType == 'integrated')
  <p>Programet e integruara të studimeve të ciklit të dytë realizohen me 300 ose 360 kredite ECTS dhe kohëzgjatje normale respektivisht 5 dhe 6 vite akademike.</p>
  @endif

  <columns column-count="2" vAlign="justify" column-gap="4">

  <h2>Sistemi i Vlerësimit</h2>
  <p>Sistemi i vlerësimit nga 1 deri në 10.</p>

  <h2>Mesatarja e Përgjithshme e Notave GPA</h2>
  <p>Mesatarja e përgjithshme e notave nxirret nga shumëzimi i notës përfundimtare të marrë nga lënda me kreditet përkatëse dhe shuma që del pjesëtohet me shumën e përgjithshme të krediteve. Shuma që del nga pjesëtimi rrumbullakoset me dy shifra pas presjes dhe përbën mesataren e përgjithshme të notave nga A deri në F, NA dhe I si më poshtë për semester.</p>

  <h2>Mesatarja Kumulative e Përgjithshme e Notave CGPA</h2>
  <p>Mesatarja Kumulative e Përgjithshme e notave nxirret nga shumëzimi i notës përfundimtare të marrë nga lënda me kreditet përkatëse dhe shuma qe del pjesëtohet me shumën e përgjithshme të krediteve për të gjitha lëndët që studenti ka marrë gjatë periudhës së studimeve. Në këtë mesatare nuk llogariten lëndët të cilat janë të transferuara nga programe të universiteteve të tjera. Shuma që del nga pjesëtimi rrumbullakoset me dy shifra pas presjes dhe përbën mesataren e përgjithshme të notave nga A deri në F siç është listuar më lart, si dhe NA dhe I:<br>
  <strong>I- Me mangësi:</strong> Llogaritet si (F) Studenti nuk arrin të përfundojë kërkesat e një lëndë.<br>
  <strong>NA- Nuk ka marrë pjesë:</strong> Llogaritet si (F) Studenti ka dështuar në përmbushjen e kërkesave dhe detyrimeve për kalimin e lëndës ose nuk e ka frekuentuar atë.</p>

  <h2>Vetëm Kredite - Përfshihet Në Kreditet e Fituara Por Nuk Llogaritet Në GPA</h2>
  <p>
    <strong>S- Mjaftueshëm:</strong> Nota (S) i jepet studentit në lëndët në të cilat ai ka qënë i suksesshëm, por që nuk llogariten në mesatare.<br>
    <strong>T-Transferuar:</strong> Nota (T) u shënohet studentëve të cilët janë transferuar ose kanë kryer program shkëmbimi.<br>
    <strong>U-Pamjaftueshëm:</strong> Nota (U) i jepet studentit në lëndët në të cilat ai ka qënë i pasuksesshëm, por që nuk llogariten në mesatare.<br>
  </p>

  <h2>Pa Kredite - Nuk Përfshihet Në Kreditet e Fituara Dhe Nuk Llogaritet As Në GPA</h2>
  <p>
    <strong>EX- Përjashtuar nga detyrimi:</strong> Nota (EX) i jepet studentit, i cili përjashtohet nga marrja e një lënde sipas përcaktimeve të rregullores. Studentit nuk i njihen kreditet nga lënda e përjashtuar. Nota (EX) nuk llogaritet në mesatare, por pasqyrohet në listën e notave.<br>
    <strong>NI- Nuk është përfshirë:</strong> Nota (NI) jepet për të përshkruar lëndët në të cilat është regjistruar studenti, por që nuk llogariten në mesataren e notave. Kjo notë paraqitet në listën e notave të studentit së bashku me notën-shkronjë që ai ka marrë në atë lëndë. Lënda në të cilën studenti ka marrë notën (NI) nuk mund të përsëritet.<br>
    <strong>P-Në vijim:</strong> Progresi i kënaqshëm. Notë e përkohshme për lëndën në vijim, e cila nuk llogaritet në mesatare.<br>
  </p>

  <h2>Përsëritja e Një Lënde</h2>
  <p>Studentët që marrin D- dhe F duhet domosdoshmërisht të përsërisin lëndën në semestrin pasardhës në të cilin ofrohet ajo lëndë.
    Për të përmirësuar mesataren e tyre, studentët kanë mundësi të përsërisin lëndët që kanë marrë më parë.
    Në të dy rastet, lënda e përsëritur është e shënuar me (R) , ndërkohë që nota e marrë më parë është ende e treguar në semestrin paraardhës.
    Nëse lënda e përzgjedhur për t’u përsëritur është lëndë jo e detyrueshme apo është zëvendësuar me një lëndë tjetër,
    studenti mund të marrë lëndën zëvendësuese që është miratuar nga departamenti.
    Kreditet dhe pikët e lëndës së regjistruar llogariten tek mesataja e përgjithshme (CGPA).</p>

  <h2>Provimet Shtesë</h2>
  <p>Studentëve u jepet e drejta të përdorin vetëm një herë të drejtën e provimit shtesë për jo më shumë se tri lëndë.</p>

  <columnbreak />

  <div>&nbsp;</div>

  <h2>Notat e Përllogaritura në Mesatare</h2>
  @include("student_affairs.evaluation_system")

  <h2>Klasifikimi i përgjithshëm i kualifikimit</h2>

  <table style="border: 1px solid black; border-collapse: collapse; font-size: 9px; float: none; margin: 0 auto; width: 100%;">
    <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px;">
      <th class="text-left" style="width: 30mm; padding: 1mm;">Student Ekselent</th>
      <td>: 10</td>
    </tr>
    <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
      <th class="text-left" style="width: 30mm; padding: 1mm;">Student i Shkëlqyer</th>
      <td>: 9.5 - 9.9</td>
    </tr>
    <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
      <th class="text-left" style="width: 30mm; padding: 1mm;">Student me arritje shumë të mira</th>
      <td>: 8 - 9.4</td>
    </tr>
    <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
      <th class="text-left" style="width: 30mm; padding: 1mm;">Student me arritje të mira</th>
      <td>: 7 - 7.9</td>
    </tr>
    <tr style="border-style:solid; border-color: #aaa; border-top: 1px;">
      <th class="text-left" style="width: 30mm; padding: 1mm;">Student me arritje të kënaqshme</th>
      <td>: nën 7</td>
    </tr>
  </table>

  <h2>Shkurtesat</h2>
  <table style="font-size: 9px; border: 1px solid black; width: 100%; border-collapse: collapse;">
    <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px;">
      <th style="text-align: left; padding: 1mm;">Sem. </td><td>: Semestrale</td>
      <th style="text-align: left; padding: 1mm; border-left: 1px solid #aaa;">Cum. </td><td>: Të mbetura</td>
    </tr>
    <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
      <th style="text-align: left; padding: 1mm;">Cr. Att. </td><td>: Kreditet e Ndjekura</td>
      <th style="text-align: left; padding: 1mm; border-left: 1px solid #aaa;">Cr. Comp. </td><td>: Kreditet e Plotësuara</td>
    </tr>
    <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
      <th style="text-align: left; padding: 1mm;">ECTS Att. </td><td>: ECTS e Ndjekura</td>
      <th style="text-align: left; padding: 1mm; border-left: 1px solid #aaa;">ECTS Comp. </td><td>: ECTS e Plotësuara</td>
    </tr>
    <tr style="border-style:solid; border-color: #aaa; border-bottom: 1px; border-top: 1px;">
      <th style="text-align: left; padding: 1mm;">GPA </td><td>: Nota Mesatare</td>
      <th style="text-align: left; padding: 1mm; border-left: 1px solid #aaa;">CGPA </td><td>: Nota Mesatare e Përgjithshme (e ponderuar)</td>
    </tr>
    <tr style="border-style:solid; border-color: #aaa; border-top: 1px;">
      <th style="text-align: left; padding: 1mm;">MES </td><td>: Nota mesatare sipas sistemit shqiptar të vlerësimit</td>
      <th style="text-align: left; padding: 1mm; border-left: 1px solid #aaa;">MES Pr. </td><td>: Nota mesatare e përgjithshme sipas sistemit shqiptar të vlerësimit</td>
    </tr>
  </table>

  <div>&nbsp;</div>

  <h2>Elementët E Sigurisë Së Transkriptit Zyrtar</h2>
  <p>Transkripti është zyrtar atëherë kur paraqitet në formatin e letrës me ngjyrë dhe me vulë të institucionit.
    Transkripti përmban nënshkrimin me ngjyrë blu nga përgjegjësi i zyrës së sekretarisë mësimore, i cili gjendet mbi vulën zyrtare të institucionit.
    Dublikatet dhe fotokopjet nuk janë zyrtare.
    Për të vërtetuar origjinalitetin e transkriptit, ju lutem skanoni kodin QR në faqen e parë ose vizitoni <u>https://bis.beder.edu.al/validate</u>.
    Për informacion të mëtejshëm ju lutem telefononi +355 4 2419 200.</p>
  </columns>
</div>