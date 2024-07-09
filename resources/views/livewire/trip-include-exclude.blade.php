<style>
    :is(.trip-exclude, .trip-includes) :is(ol,ul){
        list-style: none;
    }
    :is(.trip-exclude, .trip-includes) :is(ol,ul) li{

        position: relative;
        margin-bottom: 6px;
        padding:10px 0 10px 34px;
        border-top:1px solid #EFF1F5;
     }
     .trip-includes :is(ol,ul) li::before{
        background-color: #58C27D;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M8.6 14.6L15.65 7.55L14.25 6.15L8.6 11.8L5.75 8.95L4.35 10.35L8.6 14.6ZM10 20C8.61667 20 7.31667 19.7375 6.1 19.2125C4.88333 18.6875 3.825 17.975 2.925 17.075C2.025 16.175 1.3125 15.1167 0.7875 13.9C0.2625 12.6833 0 11.3833 0 10C0 8.61667 0.2625 7.31667 0.7875 6.1C1.3125 4.88333 2.025 3.825 2.925 2.925C3.825 2.025 4.88333 1.3125 6.1 0.7875C7.31667 0.2625 8.61667 0 10 0C11.3833 0 12.6833 0.2625 13.9 0.7875C15.1167 1.3125 16.175 2.025 17.075 2.925C17.975 3.825 18.6875 4.88333 19.2125 6.1C19.7375 7.31667 20 8.61667 20 10C20 11.3833 19.7375 12.6833 19.2125 13.9C18.6875 15.1167 17.975 16.175 17.075 17.075C16.175 17.975 15.1167 18.6875 13.9 19.2125C12.6833 19.7375 11.3833 20 10 20Z' fill='%2358C27D'/%3E%3C/svg%3E%0A");
        mask-image: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M8.6 14.6L15.65 7.55L14.25 6.15L8.6 11.8L5.75 8.95L4.35 10.35L8.6 14.6ZM10 20C8.61667 20 7.31667 19.7375 6.1 19.2125C4.88333 18.6875 3.825 17.975 2.925 17.075C2.025 16.175 1.3125 15.1167 0.7875 13.9C0.2625 12.6833 0 11.3833 0 10C0 8.61667 0.2625 7.31667 0.7875 6.1C1.3125 4.88333 2.025 3.825 2.925 2.925C3.825 2.025 4.88333 1.3125 6.1 0.7875C7.31667 0.2625 8.61667 0 10 0C11.3833 0 12.6833 0.2625 13.9 0.7875C15.1167 1.3125 16.175 2.025 17.075 2.925C17.975 3.825 18.6875 4.88333 19.2125 6.1C19.7375 7.31667 20 8.61667 20 10C20 11.3833 19.7375 12.6833 19.2125 13.9C18.6875 15.1167 17.975 16.175 17.075 17.075C16.175 17.975 15.1167 18.6875 13.9 19.2125C12.6833 19.7375 11.3833 20 10 20Z' fill='%2358C27D'/%3E%3C/svg%3E%0A");
     }
     .trip-exclude :is(ol,ul) li::before{
        background-color: #E84B4B;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M6.4 15L10 11.4L13.6 15L15 13.6L11.4 10L15 6.4L13.6 5L10 8.6L6.4 5L5 6.4L8.6 10L5 13.6L6.4 15ZM10 20C8.61667 20 7.31667 19.7375 6.1 19.2125C4.88333 18.6875 3.825 17.975 2.925 17.075C2.025 16.175 1.3125 15.1167 0.7875 13.9C0.2625 12.6833 0 11.3833 0 10C0 8.61667 0.2625 7.31667 0.7875 6.1C1.3125 4.88333 2.025 3.825 2.925 2.925C3.825 2.025 4.88333 1.3125 6.1 0.7875C7.31667 0.2625 8.61667 0 10 0C11.3833 0 12.6833 0.2625 13.9 0.7875C15.1167 1.3125 16.175 2.025 17.075 2.925C17.975 3.825 18.6875 4.88333 19.2125 6.1C19.7375 7.31667 20 8.61667 20 10C20 11.3833 19.7375 12.6833 19.2125 13.9C18.6875 15.1167 17.975 16.175 17.075 17.075C16.175 17.975 15.1167 18.6875 13.9 19.2125C12.6833 19.7375 11.3833 20 10 20Z' fill='%23E84B4B'/%3E%3C/svg%3E ");;
        mask-image: url("data:image/svg+xml,%3Csvg width='20' height='20' viewBox='0 0 20 20' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M6.4 15L10 11.4L13.6 15L15 13.6L11.4 10L15 6.4L13.6 5L10 8.6L6.4 5L5 6.4L8.6 10L5 13.6L6.4 15ZM10 20C8.61667 20 7.31667 19.7375 6.1 19.2125C4.88333 18.6875 3.825 17.975 2.925 17.075C2.025 16.175 1.3125 15.1167 0.7875 13.9C0.2625 12.6833 0 11.3833 0 10C0 8.61667 0.2625 7.31667 0.7875 6.1C1.3125 4.88333 2.025 3.825 2.925 2.925C3.825 2.025 4.88333 1.3125 6.1 0.7875C7.31667 0.2625 8.61667 0 10 0C11.3833 0 12.6833 0.2625 13.9 0.7875C15.1167 1.3125 16.175 2.025 17.075 2.925C17.975 3.825 18.6875 4.88333 19.2125 6.1C19.7375 7.31667 20 8.61667 20 10C20 11.3833 19.7375 12.6833 19.2125 13.9C18.6875 15.1167 17.975 16.175 17.075 17.075C16.175 17.975 15.1167 18.6875 13.9 19.2125C12.6833 19.7375 11.3833 20 10 20Z' fill='%23E84B4B'/%3E%3C/svg%3E ");;
     }
     :is(.trip-exclude, .trip-includes) :is(ol,ul) li::before{
        -webkit-mask-size:contain;
        mask-size:contain;
        width: 20px;
        height: 20px;
        content: '';
        position: absolute;
        top:16px;
        left: 0;

    }
    @media(min-width:767px){
        :is(.trip-exclude, .trip-includes)  :is(ol,ul) li{
            padding:16px 0 16px 34px;
        }
        :is(.trip-exclude, .trip-includes)  :is(ol,ul) li::before{
            top:20px;
        }
    }
</style>
<div class="{{$showInclude || $showExclude ? 'lg:mb-16 mb-8 scroll-mt-10' : 'hidden'}}">
    <div class="space-y-8">
        @if($showInclude)
            <div class="">
                <h2 class="text-5xl include-title ">{{$includeExcludes['includes_title']}}</h2>

                <div class="mt-8 trip-includes ">
        {{--        <x-editor-description :content="$includeExcludes['includes_list']" />--}}
                    <div id="editorJsIncludes"></div>
                    <textarea type="hidden" id="blocksIncludes" class="hidden" name="blocks"
                            hidden>{{ $includeExcludes['includes_list'] }}</textarea>
                </div>
            </div>
        @endif
        @if($showExclude)
            <div class="">
                <h2 class="text-4xl exclude-title">{{$includeExcludes['excludes_title']}}</h2>
                <div class="mt-8 trip-exclude">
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