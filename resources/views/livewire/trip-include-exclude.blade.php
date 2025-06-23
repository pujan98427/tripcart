<style>
    :is(.trip-exclude, .trip-includes) :is(ol,ul){
        list-style: none;
        padding:0; 
    }
    :is(.trip-exclude, .trip-includes) :is(ol,ul) li{
        position: relative;
        padding:0 0 0 34px;
     }
    :is(.trip-exclude, .trip-includes) :is(ol,ul) li:not(:last-child){
        margin-bottom: 12px;
     }
     .trip-includes :is(ol,ul) li::before{
        background-color: #58C27D;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='22' height='22' viewBox='0 0 22 22' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M6.5 11L9.5 14L15.5 8M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
        mask-image: url("data:image/svg+xml,%3Csvg width='22' height='22' viewBox='0 0 22 22' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M6.5 11L9.5 14L15.5 8M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
     }
     .trip-exclude :is(ol,ul) li::before{
        background-color: #E84B4B;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z' stroke='%23E84B4B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E ");
        mask-image: url("data:image/svg+xml,%3Csvg width='24' height='24' viewBox='0 0 24 24' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M15 9L9 15M9 9L15 15M22 12C22 17.5228 17.5228 22 12 22C6.47715 22 2 17.5228 2 12C2 6.47715 6.47715 2 12 2C17.5228 2 22 6.47715 22 12Z' stroke='%23E84B4B' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E ");
     }
     :is(.trip-exclude, .trip-includes) :is(ol,ul) li::before{
        -webkit-mask-size:contain;
        mask-size:contain;
        width: 20px;
        height: 20px;
        content: '';
        position: absolute;
        top:4px;
        left: 0;

    }
    @media(min-width:767px){
        :is(.trip-exclude, .trip-includes)  :is(ol,ul) li{
            padding:0 0 0 34px;
        }
    }
</style>
<div>
    <div class="space-y-8">
        @if($showInclude)
            <div class="">
                <h2 class="text-tc_4xl include-title ">{{$includeExcludes['includes_title']??'Includes'}}</h2>

                <div class="mt-6 md:mt-8 trip-includes ">
        {{--        <x-editor-description :content="$includeExcludes['includes_list']" />--}}
                    <div id="editorJsIncludes"></div>
                    <textarea type="hidden" id="blocksIncludes" class="hidden" name="blocks"
                            hidden>{{ $includeExcludes['includes_list'] }}</textarea>
                </div>
            </div>
        @endif
        @if($showExclude)
            <div class="">
                <h2 class="text-4xl exclude-title">{{$includeExcludes['excludes_title']??'Excludes'}}</h2>
                <div class="mt-6 md:mt-8 trip-exclude">
        {{--            <x-editor-description :content="$includeExcludes['excludes_list']" />--}}
                    <div id="editorJsExcludes"></div>
                    <textarea type="hidden" id="blocksExcludes" class="hidden" name="blocks"
                            hidden>{{ $includeExcludes['excludes_list'] }}</textarea>
                </div>
            </div>
        @endif
    </div>
</div>


@push("scripts")
    <script>
        // push to window.editors if window.editors is defined and is array
            window.editors = window.editors || [];
        //     push includes and excludes editor to window.editors
            window.editors.push(
                { editorId: "editorJsIncludes", blocksId: "blocksIncludes" },
                { editorId: "editorJsExcludes", blocksId: "blocksExcludes" },
            );
    </script>
@endpush