<x-mail::message>
    Hello {{ $user->first_name }}, \
    {{ $authUser->first_name }}  has invited you to join {{ $agency->title }}.
    <x-mail::button url="{{ $url }}">
        Click here to join
    </x-mail::button>

    Best regards,
    {{ config('app.name') }}
</x-mail::message>
<x-mail::footer>
    This is an automated email from TripCart. Please do not reply to this email.
</x-mail::footer>
