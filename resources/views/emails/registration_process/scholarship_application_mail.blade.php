@component('mail::message')
# New Scholarship Application

A new scholarship application has been received by the system.

**Applicant Name:** {{ $application->name }} {{ $application->surname }}  
**E-mail:** {{ $application->email }}

**Scholarship claims:**
@foreach ($application->scholarships as $scholarship)
- {{ $scholarship->name }}
@endforeach

@endcomponent
