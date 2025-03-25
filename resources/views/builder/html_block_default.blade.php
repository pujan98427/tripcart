
<style>
    [id='userBlockLayout-{{ $componentIndex }}'] {
        --spacingTop: {{ $style_settings && $style_settings[0] && $style_settings[0]->options ? $style_settings[0]->options->top->value . "px" : "96px" }};
        --spacingBottom: {{ $style_settings && $style_settings[0] && $style_settings[0]->options ? $style_settings[0]->options->bottom->value . "px" : "96px" }};
    }
</style>
@if ($style_settings && $style_settings[1] && $style_settings[1]->value)
    <style>
        {{ $style_settings[1]->value }}
    </style>
@endif
<div
    id="userBlockLayout-{{ $componentIndex }}"
    class=" m-[var(--section-spacing)] md:mt-[var(--spacingTop)] mb-[var(--spacingBottom)] relative html-block-section"
    >
    <div class="html-block">
        <div class="container-1320 mx-auto html-block-content">
                {!! $layout_settings[0]->value !!}
        </div>

    </div>
</div>