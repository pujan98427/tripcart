<ul class="{{ $sticking . ' flex flex-wrap items-center gap-10  border-b border-base-20 max-[1024px]:snap-x max-[1024px]:snap-mandatory max-[1024px]:flex-nowrap overflow-auto  0'  }}">
    @foreach ($tripDetailMenu as $menuName)
        <li>
            <a href="#{{ $menuName['id'] }}"
               class="{{ $menuName['id'] === $currentSection ? 'active' : '' }}">
                {{ $menuName['name'] }}
            </a>
        </li>
    @endforeach
</ul>

{{--<style>
    .sticking {
        background-color: rgba(65, 184, 131, 0.3);
        box-shadow: 0 8px 12px 0 rgba(0, 0, 0, 0.3)
    }
</style>--}}
