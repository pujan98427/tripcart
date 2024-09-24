<div>
    <div class="editorjs-content">
        @foreach($editorData as $block)
            @switch($block['type'])
                @case('paragraph')
                    <p>{!! $block['data']['text'] !!}</p>
                    @break
                @case('header')
                <h{{$block["data"]["level"]}}>{{ $block['data']['text'] }}</h{{$block["data"]["level"]}}>
                @break

                @case('list')
                <{{ $block['data']['style'] == 'ordered' ? 'ol' : 'ul' }} class="editorjs-list">
                @foreach($block['data']['items'] as $item)
                @if(is_string($item))
                    <li class="mb-2">{{ $item }}</li>
                @endif
                @endforeach
                </{{ $block['data']['style'] == 'ordered' ? 'ol' : 'ul' }}>
                @break

                @case('quote')
                <blockquote class="editorjs-quote border-l-4 border-gray-300 pl-4 mb-4">
                    <p class="  italic mb-2">{{ $block['data']['text'] }}</p>
                    <cite class="text-tc_xs font-semibold">{{ $block['data']['caption'] }}</cite>
                </blockquote>
                @break

                @case('checklist')
                    <div class="editorjs-checklist mb-4">
                        @foreach($block['data']['items'] as $item)
                            <div class="flex items-center mb-2">
                                <input type="checkbox" disabled {{ $item['checked'] ? 'checked' : '' }} class="mr-2">
                                <span>{{ $item['text'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @break

                @case('delimiter')
                    <div class="editorjs-delimiter border-gray-300 mb-4"></div>
                @break

                @case('image')
                    <div class="editorjs-image mb-4">
                        <img loading="lazy" class="max-w-full h-auto" src="{{ $block['data']['file']['url'] }}" alt="{{ $block['data']['caption'] }}">
                        @if($block['data']['caption'])
                            <p class="text-tc_xs text-gray-600 mt-2">{{ $block['data']['caption'] }}</p>
                        @endif
                    </div>
                    @break

                    @case('table')
                        <table class="table mb-4 w-full border border-gray-300 editorjs-table">
                            @foreach($block['data']['content'] as $row)
                                <tr>
                                    @foreach($row as $cell)
                                        <td class="px-4 py-2 border border-gray-300">{!! $cell !!}</td>
                                    @endforeach
                                </tr>
                            @endforeach
                        </table>
                    @break

                    @default
                        <p>Unsupported block type: {{ $block['type'] }}</p>
               @endswitch
          @endforeach
    </div>
</div>
