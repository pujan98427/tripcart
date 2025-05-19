<style>
    .sticking {
        background-color: rgba(65, 184, 131, 0.3);
        box-shadow: 0 8px 12px 0 rgba(0, 0, 0, 0.3);
    }

    .one-page-nav .active {
        border-color: rgb(var(--primary-color-100));
        color: rgb(var(--primary-color-100));
    }
</style>
<ul
    class="one-page-nav flex flex-wrap text-tc_sm items-center gap-9 border-b border-[rgb(var(--base-color-20))] max-[1024px]:snap-x max-[1024px]:snap-mandatory max-[1024px]:flex-nowrap overflow-auto"
>
    @foreach ($finalMenu as $menuName)
        <li>
            <a
                href="#{{ $menuName["id"] }}"
                class="tripNav-item border-b-2 whitespace-nowrap px-1 max-[767px]:pt-2 pb-2 inline-block font-semibold text-[rgb(var(--base-color-70))] hover:text-[rgb(var(--primary-color-100))] hover:border-[rgb(var(--primary-color-100))] border-white {{ $menuName["id"] === $currentSection ? "active" : "" }}"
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
                if (
                    scrollY > sectionTop &&
                    scrollY <= sectionTop + sectionHeight
                ) {
                    document
                        .querySelector(
                            '.one-page-nav a[href*=' + sectionId + ']',
                        )
                        ?.classList.add('active');
                } else {
                    document
                        .querySelector(
                            '.one-page-nav a[href*=' + sectionId + ']',
                        )
                        ?.classList.remove('active');
                }
            });
        }
    </script>
@endscript
