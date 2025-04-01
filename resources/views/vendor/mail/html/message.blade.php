<x-mail::layout>
{{-- Header --}}
<x-slot:header>
<x-mail::header :url="config('app.url')">
    <img class="max-w-[150px] mx-auto" src="https://tripcart.com/wp-content/uploads/2024/08/final-logo.png" alt="Tripcart logo" />
</x-mail::header>
</x-slot:header>

{{-- Body --}}
{{ $slot }}

{{-- Subcopy --}}
@isset($subcopy)
<x-slot:subcopy>
<x-mail::subcopy>
{{ $subcopy }}
</x-mail::subcopy>
</x-slot:subcopy>
@endisset

{{-- Footer --}}
<x-slot:footer>
<x-mail::footer>
    <p style="margin-top: 16px; color: #3e3e3e">
        This is an automated email from
        {{ config("app.name") }}. Please do not
        reply to this email.
    </p>
</x-mail::footer>
</x-slot:footer>
</x-mail::layout>
