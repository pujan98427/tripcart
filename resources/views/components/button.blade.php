@props([
  'id' => 'id',
  'class' =>'',
  'type' => 'submit'
])

<button
        type="{{$type}}"
        {{ $attributes->merge(['class' => $class . ' group rounded-lg  text-white    font-medium transition-all  bg-gradient-custom  ']) }}
>
    {{$slot}}
</button>
