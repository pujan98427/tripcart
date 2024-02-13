@push('styles')
    <style>
        .trip--map__container > iframe,
        .trip--map__container > img {
            width: 100%;
            border-radius: 1rem;
        }
    </style>
@endpush

<div>
    <h2 class="text-4xl ">{{$map['title']}}</h2>
    <div class="mt-8 trip--map__container">
        @if($map['map_type'] === 'iframe')
            {!! $map['iframe'] !!}
        @else
            <img src="{{$map['map_image']}}" alt="map">
        @endif
    </div>
</div>
