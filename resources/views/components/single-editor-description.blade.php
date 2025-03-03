@props([
    "content" => "",
])

<div class=" ">
    @if ($content !== "" && $content !== '""' && $content !== null && $content !== "null")
        @php
            $descriptionData = json_decode($content, true);
            $firstParagraph = collect($descriptionData["blocks"] ?? [])->firstWhere("type", "paragraph");
            $firstParagraphText = $firstParagraph["data"]["text"] ?? "";
        @endphp

        @if ($firstParagraphText)
            <p>{{ $firstParagraphText }}</p>
        @endif
    @endif
</div>
