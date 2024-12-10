@extends('mail.partials.layout')
@section('body')
@php
    $agencyName = $agency->title;
@endphp
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>Hello {{ explode(' ', $notifiable->name)[0] }},</p>
                    <div class="mt-8">
                        We are delighted to have you as part of {{ $agencyName }} and are glad you're on board. Click the link below to get started.
                    </div>
                    <div class="mt-4">
                        <a href="{{ $url ?? '' }}" class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank" rel="noopener">
                            Click here to login to your account
                        </a>
                    </div>
                    <div class="mt-4">
                        Please explore all our tours and packages to choose from the ones that match your preferences the most.
                    </div>
                    <div class="mt-4">
                        If you have any questions or need any assistance, feel free to contact us at @[email].
                    </div>
                    <div class="mt-4">
                        We hope you enjoy your experience with us!
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br />
                        <strong>
                            {{ $agencyName }} Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
