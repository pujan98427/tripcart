@props([
    "title" => "Overview",
    "content" => "",
    "page" => "",
])
@push('styles')
<style>
     .overview ul{
        list-style: none;
    }
    .overview :is(ul,ol) li{
        margin-bottom: 6px;
        padding-top:0;
    }
    .overview ul{
        margin-left: 0
    }
    .overview ul li{
        position: relative;
        padding-left:24px;
     }
     .overview  ul li::before{
        background-color: #58C27D;
        -webkit-mask-image: url("data:image/svg+xml,%3Csvg width='18' height='14' viewBox='0 0 18 14' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M17 1.91577L6 12.9158L1 7.91577' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
        mask-image: url("data:image/svg+xml,%3Csvg width='18' height='14' viewBox='0 0 18 14' fill='none' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M17 1.91577L6 12.9158L1 7.91577' stroke='%2358C27D' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'/%3E%3C/svg%3E%0A");
     }
     .overview ul li::before{
        -webkit-mask-size:contain;
        mask-size:contain;
        -webkit-mask-repeat:no-repeat;
        mask-repeat:no-repeat;
        width: 1rem;
        height: 0.68rem;
        content: '';
        position: absolute;
        top:16px;
        left: 0;
    }
    @media(min-width:767px){
        .overview  ul li::before{
            top:10px;
        }
    } 
</style>
@endpush
@if($title)
<h2 class="text-tc_4xl mb-4 overview-title">{{ $title }}</h2>
@endif
<div class="space-y-4 overview editor-content" lazy>

   <div id="editorJsOverview{{$page}}"></div>
   <textarea type="hidden" id="blocksOverview{{$page}}" class="hidden" name="blocks"
             hidden>{{ $content }}</textarea>
</div>

@push("scripts")
   <script>
      window.editors = window.editors || [];
      //     push includes and excludes editor to window.editors
      window.editors.push(
              { editorId: "editorJsOverview{{$page}}", blocksId: "blocksOverview{{$page}}" },
      );
   </script>
@endpush
