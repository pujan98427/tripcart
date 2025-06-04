@props(['grid' => false])
@if (!$grid)
    <div class="space-y-4 animate-pulse w-full">
@endif
@for ($j = 0; $j < 3; $j++)
    <div class="grid grid-cols-1 md:grid-cols-{{ 3 - $j }} gap-x-4 gap-y-8">
        @for ($i = 0; $i < (3 - $j); $i++)
            <div class="flex flex-col gap-2">
                <div class="flex items-center gap-1">
                    <div class="h-4 w-24 bg-base-20 rounded"></div>
                    <div class="h-4 w-2 bg-base-20 rounded"></div>
                </div>
                <div
                    class="h-14 bg-base-20 rounded border-2 border-base-20"
                ></div>
            </div>
        @endfor
    </div>
@endfor
@if (!$grid)
    </div>
@endif
