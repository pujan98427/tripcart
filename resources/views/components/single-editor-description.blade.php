@props([
    'content'=>''
])


<div class=" ">
    @if ($content !== "" && $content !== '""' && $content !== null && $content !=='null')
        @php
            if (gettype($content) === 'object') {
                $decodedContent = $content;
            } else {
                $decodedContent = json_decode($content);
            }
        @endphp
        @if ($decodedContent && $decodedContent->blocks && count($decodedContent->blocks)> 0 && $decodedContent->blocks[0]?->type === 'paragraph')
            <p>{{ strip_tags(html_entity_decode($decodedContent->blocks[0]?->data?->text)) }}</p>
        @endif
    @endif
</div>
