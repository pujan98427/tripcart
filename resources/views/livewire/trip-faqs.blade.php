<div>
    <div class="flex items-center justify-between mb-10">
        <h2 class="text-5xl ">Frequently Asked Questions</h2>
        <div class="flex items-center gap-2">
            <span class="text-base-70 text-sm font-medium">Expand all</span>
            <livewire:switch-toggle/>
        </div>
    </div>

    <div class="space-y-4 ">
        @foreach($faqs as $faq)
            <div class="">
                <livewire:accordion :activeAccordion="$expandItinerary" :title="$faq['title']" :description="$faq['description']"/>
            </div>
        @endforeach
    </div>

</div>
