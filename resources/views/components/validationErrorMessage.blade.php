@error($props)
    <span class="text-alert-red text-tc_xs flex items-start my-2">
        <span class="inline-block mr-2 align-middle">
            <x-svgs.ErrorSvg />
        </span>
        <span>{{ $message }}</span>
    </span>
@enderror