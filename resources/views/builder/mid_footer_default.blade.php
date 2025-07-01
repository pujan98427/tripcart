<style>
    .mid-footer{
            --footerTextColor: {{ $footerTextColor }};
            --footerBgColor: {{ $footerBgColor }};
            --logoMaxWidth: {{ $logoMaxWidth }};
            --footerMenuFontSize: {{ $footerMenuFontSize }};
            --socialIconColor: {{ $socialIconColor }};
        }
</style>

@if ($style_settings && $style_settings[4] && $style_settings[4]->value)
    <style>
        {{ $style_settings[4]->value }}
    </style>
@endif
@if (($showLogo && $siteLogo) || ($layout_settings && $layout_settings[3] && $layout_settings[3]->value) ||
    ($layout_settings && $layout_settings[4] && $layout_settings[4]->features) || $navigations_2 || $navigations_3 || $navigations_4 || $navigations_5 ||
    ($layout_settings && $layout_settings[11] && $layout_settings[11]->fields && $layout_settings[11]->fields[0] && $layout_settings[11]->fields[0]->value) || ($layout_settings && $layout_settings[11] && $layout_settings[11]->fields && $layout_settings[11]->fields[1] && $layout_settings[11]->fields[1]->features) ||
    ($layout_settings && $layout_settings[10] && $layout_settings[10]->fields && $layout_settings[10]->fields[0] && $layout_settings[10]->fields[0]->value) || ($layout_settings && $layout_settings[10] && $layout_settings[10]->fields && $layout_settings[10]->fields[1] && $layout_settings[10]->fields[1]->features) ||
    ($layout_settings && $layout_settings[9] && $layout_settings[9]->fields && $layout_settings[9]->fields[1] && $layout_settings[9]->fields[1]->value && $layout_settings[9]->fields[0]->value==true) || ($social_icons && count($social_icons)>0))
    <div id="userBlockLayout-{{ $componentIndex }}" class="bg-[rgb(var(--footerBgColor))] mid-footer-default text-[rgb(var(--footerTextColor))] mid-footer">
        @if ($layout_settings || $style_settings)
            <div class="container-1320 mx-auto">
                <div class="grid gap-7 grid-cols-[repeat(auto-fit,_minmax(225px,_1fr))] py-16 {{ $shouldApplyGridClass ? 'md:grid-cols-[400px,repeat(auto-fit,_minmax(180px,_1fr))]':'' }}">
                    <!-- column 1 -->
                    @if($layout_settings && $layout_settings[4] && $layout_settings[4]->features && count($layout_settings[4]->features) >0 || $showLogo || $layout_settings && $layout_settings[3] && $layout_settings[3]->value)
                        <div class="space-y-6 widget">
                            <div class="space-y-2">
                                @if ($showLogo)
                                <figure class="site-logo">
                                        <a class="inline-block no-underline max-w-[var(--logoMaxWidth)] " aria-label="link" href="/">
                                            @if ($siteLogo)
                                                <img
                                                    loading="lazy"
                                                    alt="Logo"
                                                    width="{{ $logoMaxWidth }}"
                                                    height="40px"
                                                    class="mx-auto "
                                                    src="{{ $siteLogo }}"
                                                />
                                            @endif
                                        </a>
                                    </figure>
                                    @endif
                                    @if ($layout_settings && $layout_settings[3] && $layout_settings[3]->value)
                                        <p class=" textarea-content logo-description">{!! nl2br(e($layout_settings[3]->value)) !!}</p>
                                    @endif
                                </div>
                        
                            @if ($layout_settings && $layout_settings[4] && $layout_settings[4]->features && count($layout_settings[4]->features) >0)
                                <div class="space-y-5">
                                    @foreach ($layout_settings[4]->features as $field)
                                        <div
                                            class="flex items-center gap-2 text-tc_sm text-[rgb(var(--footerTextColor))]"
                                        >
                                            <span
                                                class="inline-block align-middle text-[rgb(var(--footerTextColor))] icon"
                                            >
                                                @if ($field[0] && ($field[0]->value || $field[0]->value === "0"))
                                                    <svg width="16" height="16" viewBox="{{$field[0]->viewBox}}" fill="currentcolor">
                                                        <path d="{{$field[0]->path}}" stroke="currentcolor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"></path>
                                                    </svg>
                                                @endif
                                            </span>
                                            <a href="{{ $field && $field[2]->value? $field[2]->value:'#' }}" aria-label="link" class="field-title">{{ $field && $field[1]->value ? $field[1]->value:'' }}</a>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    @endif
                    <!-- column 2 -->
                    @if ($navigations_2)
                        <livewire:footer.navigation
                            :navigation_title="$navigations_2_title"
                            :navigations="$navigations_2"
                        >
                    @endif
                    @if ($navigations_3)
                        <livewire:footer.navigation
                            :navigation_title="$navigations_3_title"
                            :navigations="$navigations_3"
                        >
                    @endif
                    @if ($navigations_4)
                        <livewire:footer.navigation
                            :navigation_title="$navigations_4_title"
                            :navigations="$navigations_4"
                        >
                    @endif
                    @if ($navigations_5)
                        <livewire:footer.navigation
                            :navigation_title="$navigations_5_title"
                            :navigations="$navigations_5"
                        >
                    @endif
                </div>
            </div>
            @if (($layout_settings && $layout_settings[11] && $layout_settings[11]->fields && $layout_settings[11]->fields[0] && $layout_settings[11]->fields[0]->value)||($layout_settings && $layout_settings[11] && $layout_settings[11]->fields && $layout_settings[11]->fields[1] && $layout_settings[11]->fields[1]->features && count($layout_settings[11]->fields[1]->features) >0)
            ||($layout_settings && $layout_settings[10] && $layout_settings[10]->fields && $layout_settings[10]->fields[0] && $layout_settings[10]->fields[0]->value)||($layout_settings && $layout_settings[10] && $layout_settings[10]->fields && $layout_settings[10]->fields[1] && $layout_settings[10]->fields[1]->features && count($layout_settings[10]->fields[1]->features) >0)
            ||($layout_settings && $layout_settings[9] && $layout_settings[9]->fields && $layout_settings[9]->fields[1] && $layout_settings[9]->fields[1]->value && $layout_settings[9]->fields[0]->value==true) || (count($social_icons)>0))
                <div class="py-10 border-t  border-white/[0.08] footer-client-section">
                    <div class=" container-1320 mx-auto">
                        <div class="flex gap-7 item-center justify-between flex-wrap tablet-md:flex-nowrap">
                            <!-- //recommended -->
                            @if ($layout_settings && $layout_settings[11] && $layout_settings[11]->fields && $layout_settings[11]->fields[1] && $layout_settings[11]->fields[1]->features && count($layout_settings[11]->fields[1]->features) >0)
                                <div class="space-y-6 md:flex-1">
                                    @if ($layout_settings && $layout_settings[11] && $layout_settings[11]->fields && $layout_settings[11]->fields[0])
                                        <div for="" class="text-tc_xl font-semibold">{{ $layout_settings[11]->fields[0]->value? $layout_settings[11]->fields[0]->value.':':null }}</div>
                                    @endif
                                    <livewire:footer.recommendations
                                        :recommendations="$layout_settings && $layout_settings[11] && $layout_settings[11]->fields && $layout_settings[11]->fields[1]?$layout_settings[11]->fields[1]->features:null"
                                        :imageSize="'max-w-[110px]'"
                                    />
                                </div>
                            @endif
                            <!-- Affiliated With: -->
                            @if ($layout_settings && $layout_settings[10] && $layout_settings[10]->fields && $layout_settings[10]->fields[1] && $layout_settings[10]->fields[1]->features && count($layout_settings[10]->fields[1]->features) >0)
                                <div class="space-y-6 md:flex-1">
                                    @if ($layout_settings && $layout_settings[10] && $layout_settings[10]->fields && $layout_settings[10]->fields[0])
                                        <div for="" class="text-tc_xl font-semibold">{{ $layout_settings[10]->fields[0]->value ?$layout_settings[10]->fields[0]->value.':':null }}</div>
                                    @endif
                                    <livewire:footer.affiliations
                                        :affiliations="$layout_settings && $layout_settings[10] && $layout_settings[10]->fields && $layout_settings[10]->fields[1]?$layout_settings[10]->fields[1]->features:null"
                                        :imageSize="'max-w-[110px]'"
                                    />
                                </div>
                            @endif
                            <!-- Follow Us: -->
                            @if ($layout_settings && $layout_settings[9] && $layout_settings[9]->fields && $layout_settings[9]->fields[0] && $layout_settings[9]->fields[0]->value==true)
                                <div class="space-y-6">
                                    @if ($layout_settings && $layout_settings[9] && $layout_settings[9]->fields && $layout_settings[9]->fields[1])
                                        <div for="" class="text-tc_xl font-semibold">{{ $layout_settings[9]->fields[1]->value ? $layout_settings[9]->fields[1]->value.':' :null }}</div>
                                    @endif
                                    <livewire:footer.followus
                                        :social_icons="$social_icons"
                                        :social_icon_urls="$social_icon_urls"
                                    />
                                </div>
                            @endif
                        </div>
                    </div>

                </div>
            @endif
        @endif
    </div>
@else
    <div></div>
@endif
