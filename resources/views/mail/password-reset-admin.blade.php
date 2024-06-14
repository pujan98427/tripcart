<x-mail::layout>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="config('app.url')">
            {{ config('app.name') }}
        </x-mail::header>
    </x-slot:header>

    {{-- Body --}}
    Hello {{ $admin->first_name }}, \
    {{ $user->first_name }} has successfully joined your team. You have provided him {{ $roles }} role.
    If you haven’t added this user, please login to your dashboard and remove the user.

    Best regards,
    {{ config('app.name') }}

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer>
            This is an automated email from {{ config('app.name') }}. Please do not reply to this email.
        </x-mail::footer>
    </x-slot:footer>
</x-mail::layout>

