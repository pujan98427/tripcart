<div>
    <div class="flex items-center justify-between mb-10">
        <h2 class="text-5xl">{{ $sectionTitle }}</h2>
        <div class="flex items-center gap-2">
            <span class="[rgb(var(--base-color-80))] text-sm font-medium whitespace-nowrap">Expand all</span>
            <livewire:switch-toggle :component="'faq'"/>
        </div>
    </div>

    <div class="space-y-4 ">
        @foreach($faqs as $faq)
        @if ($faq['type']=='faq')
            <livewire:accordion :activeAccordion="$expandItinerary" :title="$faq['title']"
                :description="$faq['description']" />
                @if (!$loop->last)
                <div class="border-b border-[rgb(var(--base-color-20))] my-4"></div>
                @endif
        @else
        <div>
            <p class="bg-base-20 font-medium text-xl rounded-lg text-[rgb(var(--primary-color-100))] px-4 md:px-6 py-2.5 mb-4">{{ $faq['title'] }}
            </p>
            @foreach ($faq['child'] as $child_faq)
            <div class="pl-2 md:pl-6">
                <livewire:accordion :activeAccordion="$expandItinerary" :title="$child_faq['title']"
                    :description="$child_faq['description']" />
                @if (!$loop->last)
                <div class="border-b border-[rgb(var(--base-color-20))] my-4"></div>
                @endif
            </div>
            @endforeach
        </div>
        @endif
        @endforeach
    </div>

</div>
