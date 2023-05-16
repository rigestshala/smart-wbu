<x-mail::message>
# Appointment Ending Soon

This is to inform you that the appointment for <strong>{{ $personnel->fullname }}</strong> ends <strong>{{ $appointment->end_date->diffForHumans() }}</strong>. <br>
Please take necessary actions for the personnel.
<br>


Appointment details: <br>
Personnel name: <strong>{{ $personnel->fullname }}</strong> <br>
Appointment end date: <strong>{{ $appointment->end_date->format('F j, Y') }}</strong> <br>


<x-mail::button :url="route('personnel.show', $personnel->id).'#appointments'">
    View appointment
</x-mail::button>

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
