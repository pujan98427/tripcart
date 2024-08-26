@props([
    "title" => "Overview",
    "content" => "",
    "page" => "",
])
@if($title)
<h2 class="text-tc_4xl mb-4 overview-title">{{ $title }}</h2>
@endif
<div class="space-y-4 overview editor-content">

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
