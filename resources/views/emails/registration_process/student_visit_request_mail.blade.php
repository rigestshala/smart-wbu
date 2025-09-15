@component('mail::message')
# Student Visit Request

A student has expressed their desire to visit WBU.

- **Application ID:** {{ $application->id }}
- **Applicant Name:** {{ $application->name }} {{ $application->surname }}
- **E-mail:** {{ $application->email }}

Thanks,<br>
{{ config('app.name') }}
@endcomponent