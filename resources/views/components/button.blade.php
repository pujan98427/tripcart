@props([
  'id' => 'id',
  'class' =>'',
  'type' => 'submit'
])

<button
        type="{{$type}}"
        {{ $attributes->merge(['class' => $class . ' group rounded-lg  text-[rgb(var(--white-color))]    font-medium transition-all  bg-gradient-custom  ']) }}
>
    {{$slot}}
</button>
