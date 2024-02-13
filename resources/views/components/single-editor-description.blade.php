@props([
    'content'=>''
])


<div class="space-y-4 ">
    @if ($content !== "" && $content !== '""' && $content !== null && $content !=='null')
        @php
            if (gettype($content) === 'object') {
                $decodedContent = $content;
            } else {
                $decodedContent = json_decode($content);
            }
        @endphp
        @if ($decodedContent->blocks && count($decodedContent->blocks)> 0)
            <p>{{ strip_tags(html_entity_decode($decodedContent->blocks[0]->data->text)) }}</p>
        @endif
    @endif
</div>
