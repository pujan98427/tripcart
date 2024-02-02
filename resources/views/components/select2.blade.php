@props([
    'options' => 'options'
])

<link rel="stylesheet" href="{{ asset('css/nice-select2.css') }}" />

<select class="selectize wide">
    @foreach ($options as $option)
        {{-- static text --}}

        <option value="">Nothing</option>
        <option value="">some option</option>
        <option value="">another option</option>
    @endforeach
</select>
