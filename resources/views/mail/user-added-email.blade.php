@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Hello
                        {{ $user->first_name ?? '' }},
                    </p>
                    <div class="mt-8">
                        {{ $authUser->first_name ?? '' }} {{ $authUser->lat_name ?? '' }}
                        has invited you to join
                        {{ $agency->title ?? '' }}.
                    </div>
                    <div class="mt-4">
                        <a href="{{ $url ?? '' }}" class="font-semibold block text-[rgb(var(--primary-color-100))]" target="_blank" rel="noopener">
                            Click here to join
                        </a>
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br />
                        <strong>
                            {{ $agency->title ?? '' }}
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
