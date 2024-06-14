<x-mail::message>
    Hello {{ $admin->first_name }}, \
    {{ $user->first_name }} has successfully joined your team. You have provided him {{ $roles }} role.
    If you haven’t added this user, please login to your dashboard and remove the user.

    Best regards,
    {{ config('app.name') }}
</x-mail::message>
<x-mail::footer>
    This is an automated email from TripCart. Please do not reply to this email.
</x-mail::footer>
