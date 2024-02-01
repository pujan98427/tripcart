@props([
'gallery' => '',
'index' => '',
])
<a data-fslightbox="gallery" href="{{ $gallery['image'] }}" class=" relative group  first:row-span-2 first:col-span-8 max-h-[282px] first:max-h-[569px] {{ $index >=5 ? 'hidden' : '' }}">

        <img class="w-full h-full object-cover cursor-pointer " 
        srcset="{{ $gallery['image'] }} 480w, {{ $gallery['image'] }} 800w" sizes="(max-width: 600px) 480px,
                    800px" src="{{ $gallery['image'] }}" alt="{{ $gallery['image_title'] }}"
        title="{{ $gallery['image_caption'] }}" />
    
    <span
        class="absolute top-2/4 left-2/4 group-hover:auto group-hover:scale-100 scale-[0.75] -translate-y-[calc(50%_-_10px)] group-hover:opacity-100 group-hover:visibility-100 -translate-x-2/4 group-hover:-translate-y-2/4 bg-white  w-16 h-16 rounded-full flex items-center justify-center opacity-0 visibility-0 cursor-pointer z-[1] transition-[all_.2s_cubic-bezier(0.5,0,0,1.25),opacity_.15s_ease-out]">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path
                d="M21 21L16.65 16.65M11 8V14M8 11H14M19 11C19 15.4183 15.4183 19 11 19C6.58172 19 3 15.4183 3 11C3 6.58172 6.58172 3 11 3C15.4183 3 19 6.58172 19 11Z"
                stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </span>
</a>
<script>
function openGallery(){
    fslightbox.open()
}
</script>