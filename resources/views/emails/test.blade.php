@component('mail::message')
# {{ $details['title'] ?? 'Hello from Laravel' }}

{{ $details['body'] ?? "This is a test email. If you see this in Mailtrap, email setup works arayyko." }}

Thanks,<br>
{{ config('app.name') }}
@endcomponent
