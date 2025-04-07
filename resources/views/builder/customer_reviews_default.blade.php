@foreach ($tripadvisor_reviews as $review)
    <h1>
        {{ $review->rating }}
    </h1>
@endforeach
