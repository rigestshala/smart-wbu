<div style="font-size:11px;">
    <div style="width:45%;float:left;text-align:center;">
        {{-- TODO: find department secretary --}}
        Sekretari i departamentit : ----- TODO ------<br /><br /> 
        <span style="font-size:12px;line-height:30px;letter-spacing:0.4em;"></span>
    </div>
    <div style="width:45%;float:right;text-align:center;">
        Lektori :  {{ $course->lecturer->title }} {{ $course->lecturer->fullname }}<br /><br />
        <span style="font-size:12px;line-height:30px;letter-spacing:0.4em;"></span>
    </div>
</div>
<br/><br/>
<table style="border-width: 1px; border-spacing: 0px; border-style: none; border-collapse: collapse;border-collapse:collapse; width:100%; margin:0 auto; border:1px solid #aaa; color:#555; font-size:10px;">
    <tr>
        <td style="border-width: 1px; padding: 5px; border-style: solid;border:1px solid #aaa;text-align:center;">Njësia Përpiluese</td>
        <td style="border-width: 1px; padding: 5px; border-style: solid;border:1px solid #aaa;text-align:center;">Njësia Kontrolluese</td>
        <td style="border-width: 1px; padding: 5px; border-style: solid;border:1px solid #aaa;text-align:center;">Njësia Miratuese</td>
    </tr>
    <tr>
        <td style="border-width: 1px; padding: 5px; border-style: solid;border:1px solid #aaa;text-align:center;">Senati</td>
        <td style="border-width: 1px; padding: 5px; border-style: solid;border:1px solid #aaa;text-align:center;">Këshilli i Sigurimit të Cilësisë</td>
        <td style="border-width: 1px; padding: 5px; border-style: solid;border:1px solid #aaa;text-align:center;">Rektorati</td>
    </tr>
</table>