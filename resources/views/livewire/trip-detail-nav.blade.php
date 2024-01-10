<ul class="flex flex-wrap items-center gap-10  border-b border-base-20 max-[1024px]:snap-x max-[1024px]:snap-mandatory max-[1024px]:flex-nowrap overflow-auto  0">

    @foreach ($tripDetailMenu as $menuName)
        <li>
            <a href="#{{ $menuName['id'] }}"
               class="{{ $menuName['id'] === $currentSection ? 'active' : '' }}">
                {{ $menuName['name'] }}
            </a>
        </li>
    @endforeach
</ul>

@script
<script>
    //need to do the deed
</script>
@endscript

