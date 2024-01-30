<style>
    .sticking {
        background-color: rgba(65, 184, 131, 0.3);
        box-shadow: 0 8px 12px 0 rgba(0, 0, 0, 0.3)
    }
    .one-page-nav .active{
        border-color:#2A85FF;
        color:#2A85FF;
    }
</style>
<ul class="one-page-nav flex flex-wrap items-center gap-10  border-b border-base-20 max-[1024px]:snap-x max-[1024px]:snap-mandatory max-[1024px]:flex-nowrap overflow-auto  0">

    @foreach ($tripDetailMenu as $menuName)
    <li>
        <a href="#{{ $menuName['id'] }}" class="tripNav-item border-b-2 px-1 pb-2 inline-block font-semibold text-base-50 hover:text-primary-100 hover:border-primary-100 border-white  {{ $menuName['id'] === $currentSection ? 'active' : '' }}">
            {{ $menuName['name'] }}
        </a>
    </li>
    @endforeach
</ul>

@script
<script>
    const sections = document.querySelectorAll("section[id]");
    window.addEventListener("scroll", navHighlighter);
    function navHighlighter() {
        let scrollY = window.pageYOffset;
        sections.forEach(current => {
            const sectionHeight = current.offsetHeight;
            const sectionTop = (current.getBoundingClientRect().top + window.pageYOffset) - 50;
            sectionId = current.getAttribute("id");
            console.log(sectionId);
            if (
                scrollY > sectionTop &&
                scrollY <= sectionTop + sectionHeight
            ) {
                document.querySelector(".one-page-nav a[href*=" + sectionId + "]").classList.add("active");
            } else {
                document.querySelector(".one-page-nav a[href*=" + sectionId + "]").classList.remove("active");
            }
        });
    }
</script>
@endscript

