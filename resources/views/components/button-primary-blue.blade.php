@props([
  'id' => 'id',
  'class' =>'',
  'type' => 'submit'
])

<button
        type="{{$type}}"
        {{ $attributes->merge(['class' => $class . 'group relative  overflow-hidden  rounded-lg border-2 text-[rgb(var(--primary-color-100))]  border--[rgb(var(--primary-color-100))]  font-medium transition-all  hover:bg-[rgb(var(--primary-color-100))] hover:text--[rgb(var(--white-color))] hover:border--[rgb(var(--primary-color-100))]']) }}
>
    {{$slot}}
</button>
