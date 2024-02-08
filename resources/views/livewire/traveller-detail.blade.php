<div>
    @if (!empty($this->detailGroup))
    <div class="bg-white shadow-6 rounded-2xl p-6 border border-base-30">
        <h3 class="text-2xl inline-flex items-center gap-4"><span
                class="bg-primary-100 text-lg text-white  flex items-center justify-center w-10 h-10 rounded-full">3</span>Add
            Traveller Details
        </h3>
        <div class="border-b border-base-30 my-4"></div>
    
        <div class="">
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
                                    class=" max-w-[120px] sass-ui text-sm border-2 h-14 border-base-30 pl-4 py-2 pr-8 w-full rounded-xl">
                                    <option value="">Mr.</option>
                                    <option value="">Ms.</option>
                                </select>
                                <x-input placeholder='Full name' type="text"/>
                            </div>
                        </div>
                        @if ($key == $this->primary_category && $i==1)
                            <div class="flex gap-6 flex-col md:flex-row">
                                <div class="space-y-3 flex-1">
                                    <label class="font-semibold ">Email Address <span
                                            class="text-alert-red">*</span></label>
                                    <x-input placeholder='Email Address' type="email"/>
                                </div>
                                <div class="space-y-3 flex-1">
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
                @if ($i < $group)
                <div class="border-b border-base-30 my-4  md:my-8"></div>
                @endif
                @endfor
            @endforeach
        </div>
    </div>
    @endif
</div>

