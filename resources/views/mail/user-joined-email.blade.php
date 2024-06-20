@extends('mail.partials.layout')
@section('body')
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <!-- Body content -->
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    <h1>
                        Hello
                        {{ $admin->first_name ?? '' }},
                    </h1>
                    @if(!blank($roles))
                        <div class="mt-8">
                            {{ $user->first_name ?? '' }} has
                            successfully joined your
                            team. You have provided
                            <strong>
                                {{ $roles ?? '' }}
                            </strong>
                            role.
                            @endif
                            <div class="mt-4 text-sm">
                                If you haven’t added this
                                user, please login to your
                                dashboard and remove the
                                user.

                            </div>
                        </div>
                        <div class="mt-8">
                            Best regards,
                            <br />
                            <strong>
                                {{ config("app.name", 'TripCart') }}
                            </strong>
                        </div>
                </div>
            </td>
        </tr>
    </table>
@endsection
