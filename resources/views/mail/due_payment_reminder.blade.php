@extends('mail.partials.layout', ['agencyName' => $agencyName, 'image' => $image, 'footerNote' => $footerNote, 'headerText' => $headerText])
@section('body')
@php
    $appName = config('app.name') ?? 'Tripcart';
@endphp
    <table class="inner-body" align="center" width="570" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td class="content-cell">
                <div class="p-8 bg-white border-base-30 rounded-lg">
                    @if(isset($content))
                        {!! $content !!}
                    @endif
                </div>
            </td>
        </tr>
    </table>
@endsection
