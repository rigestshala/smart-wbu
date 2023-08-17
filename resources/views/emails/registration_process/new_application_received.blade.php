@component('mail::message')
# New Application Received

A new application has been received by the system. Please check the related page in BIS to view the details.

- **Applicant Name:** {{ $application->name }} {{ $application->surname }}
- **City:** {{ $application->city }}
- **School:** {{ $application->school }}
- **Average:** {{ $application->average }}

@component('mail::button', ['url' => 'http://localhost:8000/admission/applications?query=' . $application->name . '%20' . $application->surname . '&filters='])
    View application
@endcomponent

Thanks,<br>
{{ config('app.name') }}
@endcomponent