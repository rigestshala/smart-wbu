@component('mail::message')
# Google token is expired

Please open the following link in browser to generate new token.

{{ $authUrl }}

Thanks,<br>
{{ config('app.name') }}
@endcomponent
