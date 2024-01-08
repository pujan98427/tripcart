@props([
  'id' => 'id',
  'class' =>'',
  'type' => 'submit'
])

<button
    :type="{{$type}}"
    {{ $attributes->merge(['class' => $class . ' group rounded border-2 text-white border-primary-100 bg-primary-100  font-medium transition-all  hover:bg-white hover:text-primary-100']) }}
>
    {{$slot}}
</button>
