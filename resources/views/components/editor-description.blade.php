@props([
    'content'=>''
])


<div class="space-y-4 ">
    @if ($content !== "" && $content !== '""' && $content !== null && $content !=='null')
        @php
//            if (gettype($content) === 'object') {
//                $decodedContent = $content;
//            } else {
//                $decodedContent = json_decode($content);
//            }
            if (is_object($content)) {
                $decodedContent = $content;
            } elseif (is_string($content) && !empty($content)) {
                $decodedContent = json_decode($content);
            } else {
                $decodedContent = null;
            }
        @endphp
        @if ($decodedContent && $decodedContent->blocks && count($decodedContent->blocks)> 0)
            @foreach($decodedContent->blocks as $block)
                @if($block->type === 'paragraph')
                    <p>{!! $block->data->text !!}</p>
                @elseif($block->type === 'header')
                    @if($block->data->level === 1)
                        <h1>{!! $block->data->text !!}</h1>
                    @elseif($block->data->level === 2)
                        <h2>{!! $block->data->text !!}</h2>
                    @elseif($block->data->level === 3)
                        <h3>{!! $block->data->text !!}</h3>

                    @elseif($block->data->level === 4)
                        <h4>{!! $block->data->text !!}</h4>

                    @elseif($block->data->level === 5)
                        <h5>{!! $block->data->text !!}</h5>

                    @elseif($block->data->level === 6)
                        <h6>{!! $block->data->text !!}</h6>
                    @endif
                @elseif($block->type === 'list')
                    @if($block->data->style === 'ordered')
                        <ol>
                            @foreach($block->data->items as $item)
                                <li>{!! $item !!}</li>
                            @endforeach
                        </ol>
                    @elseif($block->data->style === 'unordered')
                        <ul>
                            @foreach($block->data->items as $item)
                                <li>{!! $item !!}</li>
                            @endforeach
                        </ul>
                    @endif
                @elseif($block->type === 'unorderedList')
                    @if($block->data->style === 'ordered')
                        <ol>
                            @foreach($block->data->items as $item)
                                <li>{!! $item !!}</li>
                            @endforeach
                        </ol>
                    @elseif($block->data->style === 'unordered')
                        <ul>
                            @foreach($block->data->items as $item)
                                <li>{!! $item !!}</li>
                            @endforeach
                        </ul>
                    @endif
                @elseif($block->type === 'nestedList')
                    @if($block->data->style === 'ordered')
                        <ol>
                            @foreach($block->data->items as $item)
                                <li>{!! $item->content !!}</li>
                            @endforeach
                        </ol>
                    @elseif($block->data->style === 'unordered')
                        <ul>
                            @foreach($block->data->items as $item)
                                <li>{!! $item->content !!}</li>
                            @endforeach
                        </ul>
                    @endif
                @endif
            @endforeach
        @endif
    @endif
</div>
