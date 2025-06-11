<style>
    

    .one-page-nav .active {
        border-color: rgb(var(--primary-color-100));
        color: rgb(var(--primary-color-100));
    }
</style>
<ul
    class="one-page-nav   text-tc_sm  gap-9  {{ $main_trip_nav ? 'whitespace-nowrap  space-x-9 snap-x snap-mandatory  overflow-auto small-v-scroll' : '' }} {{ $sub_trip_nav ? 'flex border-b border-[rgb(var(--base-color-20))] items-center max-[1024px]:snap-x max-[1024px]:snap-mandatory max-[1024px]:flex-nowrap overflow-auto' : '' }}"
>
    @foreach ($finalMenu as $menuName)
        <li class="inline-block">
            <a
                href="#{{ $menuName["id"] }}"
                class="tripNav-item border-b-2 whitespace-nowrap px-1  pb-2 inline-block font-semibold text-[rgb(var(--base-color-70))] hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] border-white {{ $menuName["id"] === $currentSection ? "active" : "" }}"
                aria-label="{{ $menuName["name"] }}"
            >
                {{ array_key_exists($menuName["name"], $translations) ? $translations[$menuName["name"]] : $menuName["name"] }}
            </a>
        </li>
    @endforeach
</ul>

@script
    <script defer>
        const sections = document.querySelectorAll('section[id]');
        window.addEventListener('scroll', navHighlighter);

        function navHighlighter() {
            let scrollY = window.pageYOffset;
            sections.forEach((current) => {
                const sectionHeight = current.offsetHeight;
                const sectionTop =
                    current.getBoundingClientRect().top +
                    window.pageYOffset -
                    100;
                sectionId = current.getAttribute('id');
                console.log(sectionId);
                if (
                    scrollY > sectionTop &&
                    scrollY <= sectionTop + sectionHeight
                ) {
                    document
                        .querySelector(
                            '.one-page-nav a[href="#' + sectionId + '"]',
                        )
                        ?.classList.add('active');
                } else {
                    document
                        .querySelector(
                            '.one-page-nav a[href="#' + sectionId + '"]',
                        )
                        ?.classList.remove('active');
                }
            });
        }
    </script>
@endscript