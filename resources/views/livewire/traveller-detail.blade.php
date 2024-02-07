<div>
    @foreach ($this->detailGroup as $key=>$group)
        @for ($i = 1; $i <= $group; $i++)
        <div>
            <h4 class="text-2xl inline-flex items-center gap-4">Traveller {{ $i }} ({{$key}})
            </h4>
            <form class="mt-6 space-y-6">
                <div class="">
                    <label class="font-semibold ">Full Name <span class="text-alert-red">*</span></label>
                    <div class="flex gap-4 items-center mt-3">
                        <select
                            class="rounded px-4 max-w-[120px] shadow-1 h-11 border border-base-30 w-full text-sm text-base-100 placeholder-base-40">
                            <option value="">Title</option>
                            <option value="">Sub title</option>
                            <option value="">Title</option>
                        </select>
                        <x-input placeholder='Full name' type="text"/>
                    </div>
                </div>
                @if ($key == $this->primary_category && $i==1)
                    <div class="flex gap-6 flex-col md:flex-row">
                        <div class="space-y-3">
                            <label class="font-semibold ">Email Address <span
                                    class="text-alert-red">*</span></label>
                            <x-input placeholder='Email Address' type="email"/>
                        </div>
                        <div class="space-y-3">
                            <label class="font-semibold ">Phone Number <span
                                    class="text-alert-red">*</span></label>
                            <x-input placeholder='Mobile Number' type="text"/>
                        </div>
                    </div>
                @endif
                <div class="flex gap-6 flex-col md:flex-row">
                    <div class="space-y-3 flex-1">
                        <label class="font-semibold ">Date of Birth <span
                                class="text-alert-red">*</span></label>
                        <div class="flex gap-4 items-center mt-3">
                            <x-input class="text-base-100" placeholder='DD' type="text"/>
                            <x-input class="text-base-100" placeholder='MM' type="text"/>
                            <x-input class="text-base-100" placeholder='YYYY' type="text"/>
                        </div>

                    </div>

                    <div class="space-y-3 flex-1">
                        <label class="font-semibold ">Nationality <span
                                class="text-alert-red">*</span></label>

                        <x-input class="text-base-100" placeholder='Nationality' type="text"/>
                    </div>
                </div>

            </form>
        </div>
            @if(!$loop->last)

                <div class="border-b border-base-30 my-8"></div>
            @endif
        @endfor
    @endforeach
    {{-- <livewire:primary-traveller />

    <div class="border-b border-base-30 my-8"></div>

    {{-- For Adult Travellers --}}
    {{-- <livewire:secondary-traveller type="Adult" /> --}}

    {{-- <div class="border-b border-base-30 my-8"></div> --}}

    {{-- For Child Travellers --}}
    {{-- <livewire:secondary-traveller type="Child" /> --}}

</div>
