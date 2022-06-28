@component('mail::message')
# Introduction

New admission application.

@component('mail::button', ['url' => 'student'])
    View application
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent
