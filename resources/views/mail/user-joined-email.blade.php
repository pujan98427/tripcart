@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <p>
                        Hello
                        {{ $admin->first_name ?? '' }},
                    </p>
                    @if (!blank($roles))
                        <div class="mt-8">
                            <b>{{ $user->first_name ?? '' }} {{ $user->last_name ?? '' }}</b> has
                            successfully joined your
                            workspace, <b>{{ $admin->agency->title ?? '' }}</b>. They have been granted the following permissions:
                            <ul>
                                @foreach ($roles as $role)
                                    <li>
                                        <b>{{ $role }}</b>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <div class="mt-4">
                        If you did not invite this
                        user, please login to your
                        account to review and remove their
                        access.
                    </div>
                    <div class="mt-8">
                        Best regards,
                        <br />
                        <strong>
                            {{ config('app.name', 'Tripcart') }} Team
                        </strong>
                    </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
