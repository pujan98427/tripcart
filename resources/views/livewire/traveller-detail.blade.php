<div class="">
    @php
        $path = public_path('js/nationalities.json');
        $nationalities = File::get($path);
        $_nationalities = json_decode($nationalities, true);
    @endphp
                <form class="mt-6 space-y-6" wire:submit='save'>
    @foreach ($this->detailGroup as $key=>$group)
        @for ($i = 1; $i <= $group; $i++)
            <div>
                <h4 class="text-2xl inline-flex items-center gap-4">Traveller {{ $i }} ({{$key}})
                </h4>
                {{-- <form class="mt-6 space-y-6" wire:submit='save'> --}}
                    <div class="">
                        <label class="font-semibold ">Full Name <span class="text-alert-red">*</span></label>
                        <div class="flex gap-4 items-center mt-3">
                            <select
                                class=" max-w-[120px] sass-ui text-sm border-2 h-14 border-base-30 pl-4 py-2 pr-8 w-full rounded-xl" wire:model='group_travellers.{{ $i.$key }}.title'>
                                <option value=''>Title</option>
                                <option>Mr.</option>
                                <option>Ms.</option>
                            </select>
                            <input placeholder="Full Name" type="text" wire:model="group_travellers.{{ $i.$key }}.full_name"
                                class="rounded-xl  shadow-1 h-14 border-2 border-base-30 w-full text-sm text-base-100 placeholder-base-40 pl-4"/>
                        </div>
                    </div>
                    @if ($key == $this->primary_category && $i==1)
                    <div class="flex gap-6 flex-col md:flex-row">
                        <div class="space-y-3 flex-1">
                            <label class="font-semibold ">Email Address <span class="text-alert-red">*</span></label>
                            <input placeholder="Email Address" type="email" wire:model="group_travellers.{{ $i.$key }}.email"
                                class="rounded-xl  shadow-1 h-14 border-2 border-base-30 w-full text-sm text-base-100 placeholder-base-40 pl-4"/>
                        </div>
                        <div class="space-y-3 flex-1">
                            <label class="font-semibold ">Phone Number <span class="text-alert-red">*</span></label>
                            <input placeholder="Contact Number" type="text" wire:model="group_travellers.{{ $i.$key }}.phone_number"
                                class="rounded-xl  shadow-1 h-14 border-2 border-base-30 w-full text-sm text-base-100 placeholder-base-40 pl-4"/>
                        </div>
                    </div>
                    @endif
                    <div class="flex gap-6 flex-col md:flex-row">
                        <div class="space-y-3 flex-1">
                            <label class="font-semibold ">Date of Birth <span class="text-alert-red">*</span></label>
                            <div class="flex gap-4 items-center mt-3">
                                <input placeholder="DD" type="number" wire:model="group_travellers.{{ $i.$key }}.dob_day"
                                class="rounded-xl  shadow-1 h-14 border-2 border-base-30 w-full text-sm text-base-100 placeholder-base-40 pl-4"/>
                                <input placeholder="MM" type="number" wire:model="group_travellers.{{ $i.$key }}.dob_month"
                                class="rounded-xl  shadow-1 h-14 border-2 border-base-30 w-full text-sm text-base-100 placeholder-base-40 pl-4"/>
                                <input placeholder="YYYY" type="number" wire:model="group_travellers.{{ $i.$key }}.dob_year"
                                class="rounded-xl  shadow-1 h-14 border-2 border-base-30 w-full text-sm text-base-100 placeholder-base-40 pl-4"/>
                            </div>

                        </div>

                        <div class="space-y-3 flex-1">
                            <label class="font-semibold ">Nationality <span class="text-alert-red">*</span></label>

                            <select class=" sass-ui text-sm border-2 h-14 border-base-30 pl-4 py-2 pr-8 w-full rounded-xl" wire:model='group_travellers.{{ $i.$key }}.nationality'>
                                <option selected disabled value=''>Select Nationality</option>
                                @foreach($_nationalities as $nationality)
                                    <option>{{$nationality}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    {{-- <button type="submit">Save</button> --}}
                {{-- </form> --}}
            </div>
            @if ($i < $group)
                <div class="border-b border-base-30 my-4  md:my-8">
                </div>

            @endif
        @endfor
            @if (!$loop->last)
                <div class="border-b border-base-30 my-4  md:my-8">
                </div>

            @endif
    @endforeach
    <button type="submit">Save</button>
                </form>
</div>
