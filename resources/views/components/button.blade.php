@props([
  'id' => 'id',
  'class' =>'',
  'type' => 'submit'
])

<button
        type="{{$type}}"
        {{ $attributes->merge(['class' => $class . ' group rounded-lg border-2 text-white border-primary-100 bg-primary-100  font-medium transition-all hover:border-primary-100/90   hover:bg-primary-100/90']) }}
>
    {{$slot}}
</button>
