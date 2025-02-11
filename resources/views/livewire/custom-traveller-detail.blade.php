<div class="custom-traveller">
    @for($i=0;$i<$detail->traveler_size; $i++)
    <div class="mt-6 space-y-4 md:space-y-6">
        <div class="space-y-4 md:space-y-6">
            <div class="space-y-4">
                <h4 class="text-tc_lg inline-flex items-center gap-2">
                    Traveller {{$i+1}}
                </h4>
                <div class="flex sm:items-center flex-col sm:flex-row gap-4">
                    <div class="relative inputField flex-1">
                        <input
                            class="peer w-full h-[54px] bg-transparent placeholder:text-base-50 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-20))] rounded px-3 py-2 transition duration-300 ease-in-out focus:placeholder:text-white focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none focus:!shadow-none"
                            placeholder="First Name"
                            id="first_name_{{ $i }}"
                            type="text"
                            name="person[{{ $i }}][first_name]"
                            required
                        />
                        <label
                            class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95"
                        >
                            First Name
                        </label>
                        <span class="text-alert-red text-tc_xs  items-start my-2 hidden" id="error-block-wrapper-first-name-{{ $i }}">
                            <span class="inline-block mr-2 align-middle">
                                <x-svgs.ErrorSvg />
                            </span>
                            <span id="error-title"></span>
                        </span>
                    </div>
                    <div class="relative inputField flex-1">
                        <input
                            class="peer w-full h-[54px] bg-transparent placeholder:text-base-50 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-20))] rounded px-3 py-2 transition duration-300 ease-in-out focus:placeholder:text-white focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none focus:!shadow-none"
                            placeholder="Last Name"
                            id="last_name_{{ $i }}"
                            type="text"
                            name="person[{{ $i }}][last_name]"
                            required
                        />
                        <label
                            class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95"
                        >
                            Last Name
                        </label>
                        <span class="text-alert-red text-tc_xs  items-start my-2 hidden" id="error-block-wrapper-last-name-{{ $i }}">
                            <span class="inline-block mr-2 align-middle">
                                <x-svgs.ErrorSvg />
                            </span>
                            <span id="error-title"></span>
                        </span>
                    </div>

                </div>
            
                <div class="relative inputField">
                    <input
                        class="peer w-full h-[54px] bg-transparent placeholder:text-base-50 text-[rgb(var(--base-color-100))] text-sm border border-[rgb(var(--base-color-20))] rounded px-3 py-2 transition duration-300 ease-in-out focus:placeholder:text-white focus:border-[rgb(var(--primary-color-100))] openInput focus:!outline-none focus:!shadow-none"
                        placeholder="Email"
                        id="email_{{ $i }}"
                        type="email"
                        name="person[{{ $i }}][email]"
                        required
                    />
                    <label
                        class="absolute cursor-text bg-white px-1 left-[10px] top-[16px] text-[rgb(var(--primary-color-100))] text-sm transition-all transform origin-left peer-focus:-top-2 peer-focus:left-2.5 peer-focus:text-xs peer-focus:text-[rgb(var(--primary-color-100))] scale-0 peer-focus:scale-95"
                    >
                        Email
                    </label>
                    <span class="text-alert-red text-tc_xs flex items-start my-2 hidden" id="error-block-wrapper-email-{{ $i }}">
                        <span class="inline-block mr-2 align-middle">
                            <x-svgs.ErrorSvg />
                        </span>
                        <span id="error-title"></span>
                    </span>
                </div>                
            </div>
        </div>
    </div>
    @endfor
</div>
