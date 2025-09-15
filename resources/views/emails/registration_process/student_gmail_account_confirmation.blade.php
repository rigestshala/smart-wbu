@component('mail::message')
@php
    $genderSymbol = ($student->gender == false) ? 'E' : 'I';
@endphp

# {{ $genderSymbol }} dashur {{ $student->fullname }},

Adresa juaj e emailit {{ $student->email }} u hap.

Ju mund ta aksesoni llogarinë e re me passwordin **{{ $student->phone }}** në faqen [webmail.beder.edu.al](http://webmail.beder.edu.al).

Për çdo paqartësi ju lutemi të kontaktoni me zyrën e IT në adresën [it@beder.edu.al](mailto:it@beder.edu.al).

Gjithë të mirat dhe suksese,

Universiteti WESTERN BALKANS
@endcomponent
