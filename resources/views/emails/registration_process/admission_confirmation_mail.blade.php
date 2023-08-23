@component('mail::message')
# Përshëndetje {{ ucfirst($application->name) }},

Duke ju falenderuar për interesimin e shprehur, ju bëjmë me dije se aplikimi juaj është marrë me sukses, me të dhënat e mëposhtme:

- **ID i aplikimit:** {{ $application->id }}
- **Emri i aplikantit:** {{ $application->name }} {{ $application->surname }}
- **E-mail:** {{ $application->email }}
- **Cel:** {{ $application->phone }}
- **Qyteti:** {{ $application->city }}
- **Shkolla:** {{ $application->school }}
- **Mestarja e përafërt:** {{ $application->average }}

**{{ (count($studyPrograms) > 1) ? 'Programet' : 'Programi' }}:**
@foreach ($studyPrograms as $studyProgram)
- {{ $studyProgram->name }}
@endforeach

@if (count($scholarships) > 0)
**Bursat e mundshme:**
@foreach ($scholarships as $scholarship)
- {{ $scholarship->name }}
@endforeach
@endif


Për të finalizuar aplikimin tuaj dhe rezervimin e bursës, jeni të ftuar të na vizitoni në ambientet tona të universitetit ose të na shkruani në adresat elektronike për të marrë informacionin e nevojshëm.

- **Email:** [admissions@beder.edu.al](mailto:admissions@beder.edu.al)
- **Cel:** [+355 67 34 27 001](tel:+355673427001) / [+355 67 74 09 463](tel:+355677409463)

Zgjidh Kolegjin Universitar Bedër dhe jepi vetes shansin që meriton!

@component('mail::table')
|       |       |       |
|:-----:|:-----:|:-----:|
| [![Website](https://admissions.beder.edu.al/icons/www.png)](https://www.beder.edu.al) | [![Facebook](https://admissions.beder.edu.al/icons/facebook.png)](https://www.facebook.com/BEDERUNIVERSITY) | [![Instagram](https://admissions.beder.edu.al/icons/instagram.png)](https://www.instagram.com/universitetibeder/) |
| Visit our website [www.beder.edu.al](https://www.beder.edu.al) | Follow us on Facebook | Follow us on Instagram |
@endcomponent

@endcomponent
