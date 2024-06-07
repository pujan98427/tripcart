@props([
  'id' => 'id',
  'class' =>'',
  'type' => 'submit'
])

<button
        type="{{$type}}"
        {{ $attributes->merge(['class' => $class . ' group rounded-lg  border-2 text-[rgb(var(--button-font-color))] bg-[rgb(var(--button-bg-color))] border-[rgb(var(--button-border-color))] hover:bg-[rgb(var(--button-hover-bg-color))] hover:text-[rgb(var(--button-hover-font-color))] hover:border-[rgb(var(--button-hover-border-color))]  font-medium transition-all    ']) }}
>
    {{$slot}}
</button>
