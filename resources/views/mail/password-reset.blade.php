<x-mail::layout>
    {{-- Header --}}
    <x-slot:header>
        <x-mail::header :url="config('app.url')">
            {{ config('app.name') }}
        </x-mail::header>
    </x-slot:header>

    {{-- Body --}}
    Hello {{ $user->first_name }}, \
    {{ $authUser->first_name }}  has invited you to join {{ $agency->title }}.
    <x-mail::button url="{{ $url }}">
        Click here to join
    </x-mail::button>

    Best regards,
    {{ config('app.name') }}

    {{-- Footer --}}
    <x-slot:footer>
        <x-mail::footer>
            This is an automated email from {{ config('app.name') }}. Please do not reply to this email.
        </x-mail::footer>
    </x-slot:footer>
</x-mail::layout>

