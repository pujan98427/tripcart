@if ($style_settings && $style_settings[1] && $style_settings[1]->value)
    <style>
        {{ $style_settings[1]->value }}
    </style>
@endif
<div
    id="userBlockLayout-{{ $componentIndex }}"
    class="m-[var(--section-spacing)] relative html-block-section"
    >
    <div class="container-1320 mx-auto">
        <div class="html-block-content">
            {!! $layout_settings[0]->value !!}
        </div>
    </div>
</div>