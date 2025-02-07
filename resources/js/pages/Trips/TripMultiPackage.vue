<script setup lang="ts">
import Accordion from "@/components/Accordion.vue";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import RadioToggle from "@/components/RadioToggle.vue";
import Subdued from "@/components/Subdued.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ToolTip from "@/components/ToolTip.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import { ref, watch } from "vue";

const showGroupDiscount = ref(false);
const acceptDepositPayment = ref(true);
const depositType = ref("'percentage'");
const depositAmount = ref("");

const currentPackageCategory = ref({
    label: "General",
    key: "general",
});
const navigation = ref([
    { label: "General", key: "general" },
    { label: "Adult", key: "adult" },
    { label: "Child", key: "child" },
    { label: "Details", key: "details" },
]);
watch(depositType, (newType) => {
    depositAmount.value = ""; // Reset amount when type changes
});
</script>

<template>
    <div class="mt-6">
        <div class="space-y-5">
            <div class="border border-base-20 rounded-2xl p-1">
                <Accordion :class="'py-4 rounded-2xl bg-base-20 px-6'">
                    <template #AccodionTitle>
                        <h4 class="text-xl">Budget Explorer</h4>
                    </template>
                    <div class="px-6 pt-4 pb-6">
                        <div class="border-b border-base-20">
                            <nav
                                aria-label="Tabs"
                                class="-mb-px flex space-x-5"
                            >
                                <button
                                    v-for="(item, index) in navigation"
                                    :key="`tab-${index}`"
                                    @click.prevent="
                                        currentPackageCategory = item
                                    "
                                    :class="[
                                        currentPackageCategory.key == item.key
                                            ? 'border-primary-100 text-primary-100'
                                            : ' border-transparent hover:border-primary-100 hover:text-primary-100 text-base-80',
                                        'inline-flex items-center border-b  px-1 pb-3 text-sm font-semibold',
                                    ]"
                                >
                                    {{ item.label }}
                                </button>
                            </nav>
                        </div>

                        <!-- general -->
                        <div
                            class="space-y-5 mt-5"
                            v-if="currentPackageCategory.key == 'general'"
                        >
                            <div
                                class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                            >
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-medium text-base-100"
                                        for="package_type"
                                        >Package Name
                                    </label>
                                    <span
                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :centerMode="true"
                                            :bottomMode="true"
                                            >You can set multiple dates to
                                            specify when this tour is
                                            unavailable for booking.</ToolTip
                                        >
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <Input
                                        type="text"
                                        placeholder="Budget Explorer"
                                        class="w-full"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                            >
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-medium text-base-100"
                                        for="package_type"
                                        >Label
                                    </label>
                                    <span
                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :centerMode="true"
                                            :bottomMode="true"
                                            >You can set multiple dates to
                                            specify when this tour is
                                            unavailable for booking.</ToolTip
                                        >
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <Input
                                        type="text"
                                        placeholder="Recommended"
                                        class="w-full"
                                    />
                                </div>
                            </div>
                            <div
                                class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                            >
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-medium text-base-100"
                                        for="package_type"
                                        >Make this Default
                                    </label>
                                    <span
                                        class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                    >
                                        <HelpToolSvg />
                                        <ToolTip
                                            class="!z-[99999]"
                                            :centerMode="true"
                                            :bottomMode="true"
                                            >You can set multiple dates to
                                            specify when this tour is
                                            unavailable for booking.</ToolTip
                                        >
                                    </span>
                                </div>
                                <div class="flex-1">
                                    <span class="inline-flex items-center">
                                        <input
                                            id="make-this-default"
                                            class="hidden simple-checkbox"
                                            type="checkbox"
                                        />
                                        <label
                                            :for="'make-this-default'"
                                            class="rounded border bg-white border-base-30 w-5 h-5 cursor-pointer"
                                        ></label>
                                    </span>
                                </div>
                            </div>
                            <div class="border-t border-base-20"></div>
                            <div class="flex gap-4">
                                <Button>Save</Button>
                                <Button :outline="true">Delete</Button>
                            </div>
                        </div>

                        <!-- adult -->
                         <template  v-for="(item, index) in 2"
                         :key="index">
                             <div
                                 v-if=" currentPackageCategory.key == 'adult' || currentPackageCategory.key == 'child'"
                                 class="space-y-5 mt-5"
                                
                             >
                                 <div
                                     class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                 >
                                     <div
                                         class="basis-[280px] inline-flex items-center gap-1.5"
                                     >
                                         <label
                                             class="text-sm font-medium text-base-100"
                                             for="package_type"
                                             >Selling Price
                                         </label>
                                         <span
                                             class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                         >
                                             <HelpToolSvg />
                                             <ToolTip
                                                 class="!z-[99999]"
                                                 :centerMode="true"
                                                 :bottomMode="true"
                                                 >You can set multiple dates to
                                                 specify when this tour is
                                                 unavailable for booking.</ToolTip
                                             >
                                         </span>
                                     </div>
                                     <div class="flex-1">
                                         <div
                                             class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                         >
                                             <span
                                                 class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                                 >USD $</span
                                             >
                                             <Input
                                                 id="custom_payment_price"
                                                 class="w-full border-transparent"
                                                 type="text"
                                             />
                                         </div>
                                     </div>
                                 </div>
                                 <div
                                     class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                 >
                                     <div
                                         class="basis-[280px] inline-flex items-center gap-1.5"
                                     >
                                         <label
                                             class="text-sm font-medium text-base-100"
                                             for="package_type"
                                             >Crossed Price
                                         </label>
                                         <span
                                             class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                         >
                                             <HelpToolSvg />
                                             <ToolTip
                                                 class="!z-[99999]"
                                                 :centerMode="true"
                                                 :bottomMode="true"
                                                 >You can set multiple dates to
                                                 specify when this tour is
                                                 unavailable for booking.</ToolTip
                                             >
                                         </span>
                                     </div>
                                     <div class="flex-1">
                                         <div
                                             class="flex items-center gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                         >
                                             <span
                                                 class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                                 >USD $</span
                                             >
                                             <Input
                                                 id="custom_payment_price"
                                                 class="w-full border-transparent"
                                                 type="text"
                                             />
                                         </div>
                                     </div>
                                 </div>
                                 <div
                                     class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                 >
                                     <div
                                         class="basis-[280px] inline-flex items-center gap-1.5"
                                     >
                                         <label
                                             class="text-sm font-medium text-base-100"
                                             for="package_type"
                                             >Number of Pax.
                                         </label>
                                         <span
                                             class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                         >
                                             <HelpToolSvg />
                                             <ToolTip
                                                 class="!z-[99999]"
                                                 :centerMode="true"
                                                 :bottomMode="true"
                                                 >You can set multiple dates to
                                                 specify when this tour is
                                                 unavailable for booking.</ToolTip
                                             >
                                         </span>
                                     </div>
                                     <div class="flex-1 flex items-center gap-4">
                                         <div class="">
                                             <label
                                                 class="text-sm block font-medium text-base-100"
                                                 for="package_type"
                                                 >Min Pax.
                                             </label>
                                             <Input
                                                 type="number"
                                                 placeholder="2"
                                                 value="1"
                                                 class="max-w-[152px] mt-1.5"
                                             />
                                         </div>
                                         <div class="">
                                             <label
                                                 class="text-sm block font-medium text-base-100"
                                                 for="package_type"
                                                 >Min Pax.
                                             </label>
                                             <Input
                                                 type="number"
                                                 placeholder="Unlimited"
                                                 value=""
                                                 class="max-w-[152px] mt-1.5"
                                             />
                                         </div>
                                     </div>
                                 </div>
                                 <!-- Group Discount -->
                                 <div
                                     class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                                 >
                                     <div class="basis-[280px]">
                                         <label
                                             class="text-sm font-medium text-base-100"
                                             for="package_type"
                                             >Selling Price
                                         </label>
                                     </div>
                                     <div class="flex-1">
                                         <SwitchToggle
                                             label="Group Discount"
                                             v-model="showGroupDiscount"
                                         />
                                     </div>
                                 </div>
     
                                 <div
                                     class="bg-base-20 p-6 mt-6 rounded-lg"
                                     v-if="showGroupDiscount"
                                 >
                                     <p class="text-sm text-base-70">
                                         Group discount for selling price - $100
                                     </p>
                                     <div class="max-w-[688px] flex gap-5 mt-6">
                                         <div class="max-w-[344px]">
                                             <div
                                                 class="inline-flex items-center gap-1.5 mb-1.5"
                                             >
                                                 <label
                                                     for="email_address"
                                                     class="text-sm font-semibold text-base-100"
                                                     >Number of Person</label
                                                 >
                                                 <span
                                                     class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                                 >
                                                     <HelpToolSvg />
                                                     <ToolTip
                                                         class="!z-[99999]"
                                                         :centerMode="true"
                                                         :bottomMode="true"
                                                         >You can set multiple dates
                                                         to specify when this tour is
                                                         unavailable for
                                                         booking.</ToolTip
                                                     >
                                                 </span>
                                             </div>
                                             <div class="space-y-4">
                                                 <div
                                                     class="flex items-center"
                                                     v-for="(
                                                         discount, discountIndex
                                                     ) in 5"
                                                     :key="discountIndex"
                                                 >
                                                     <Input
                                                         type="number"
                                                         min="0"
                                                         readonly
                                                         tabindex="-1"
                                                         v-numericOnly
                                                     />
                                                     <span
                                                         class="text-black inline-block mx-3"
                                                     >
                                                         -
                                                     </span>
                                                     <Input
                                                         type="number"
                                                         min="0"
                                                         placeholder="Unlimited"
                                                         v-numericOnly
                                                     />
                                                 </div>
                                             </div>
                                         </div>
                                         <div class="">
                                             <div
                                                 class="inline-flex items-center gap-1.5 mb-1.5"
                                             >
                                                 <label
                                                     for="email_address"
                                                     class="text-sm font-semibold text-base-100"
                                                     >Price/person</label
                                                 >
                                                 <span
                                                     class="inline-block text-base-50 group hover:text-primary-100 relative cursor-pointer"
                                                 >
                                                     <HelpToolSvg />
                                                     <ToolTip
                                                         class="!z-[99999]"
                                                         :centerMode="true"
                                                         :bottomMode="true"
                                                         >You can set multiple dates
                                                         to specify when this tour is
                                                         unavailable for
                                                         booking.</ToolTip
                                                     >
                                                 </span>
                                             </div>
                                             <div class="space-y-4">
                                                 <div
                                                     class="flex items-center bg-white gap-1.5 max-w-[320px] pl-1 rounded border border-base-30"
                                                     v-for="(
                                                         discount, discountIndex
                                                     ) in 5"
                                                     :key="discountIndex"
                                                 >
                                                     <span
                                                         class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                                         >USD $</span
                                                     >
                                                     <Input
                                                         id="custom_payment_price"
                                                         class="w-full border-transparent h-[42px]"
                                                         type="text"
                                                     />
                                                 </div>
                                             </div>
                                         </div>
                                     </div>
                                 </div>
     
                                 <div class="border-t border-base-20"></div>
                                 <div class="flex gap-4">
                                     <Button>Save</Button>
                                     <Button :outline="true">Delete</Button>
                                 </div>
                             </div>

                         </template>

                        <!-- child -->
                        <div
                            class="space-y-5 mt-5"
                            v-if="currentPackageCategory.key == 'child'"
                        >
                            <div class="border-t border-base-20"></div>
                        </div>

                        <!-- details -->
                        <div
                            class="space-y-5 mt-5"
                            v-if="currentPackageCategory.key == 'details'"
                        >
                            <div class="border-t border-base-20"></div>
                        </div>
                    </div>
                </Accordion>
            </div>
            <Button
                classes="py-[11px] gap-2 inline-flex  px-6  text-sm mt-6"
                button-type="button"
                :outline="true"
            >
                <span class="inline-flex">
                    <AddSvg />
                </span>
                Add New Package
            </Button>
        </div>
        <div class="border-t border-base-20 my-6"></div>
        <div class="border border-base-20 rounded-2xl p-1">
            <div class="py-4 rounded-2xl bg-base-20 px-6">
                <h4 class="text-xl">Deposit Amount</h4>
                <Subdued class="!mt-1">
                    Changes made here will override global deposit payment
                    settings.
                </Subdued>
            </div>
            <div class="space-y-5 px-6 pt-4 pb-6">
                <div
                    class="flex md:items-center flex-col tablet-md:flex-row gap:4 md:gap-8"
                >
                    <div class="basis-[280px]">
                        <label
                            class="text-sm font-medium text-base-100"
                            for="package_type"
                            >Select Deposit Type
                        </label>
                    </div>
                    <div class="flex-1 space-x-4">
                        <RadioToggle
                            name="depositType"
                            label="Percentage"
                            value="percentage"
                            v-model="depositType"
                        ></RadioToggle>
                        <RadioToggle
                            name="depositType"
                            label="Fixed Amount"
                            value="fixed_amount"
                            v-model="depositType"
                        ></RadioToggle>
                    </div>
                </div>
                <div
                    class="flex flex-col tablet-md:flex-row gap:4 md:gap-8"
                    v-if="acceptDepositPayment"
                >
                    <div class="basis-[280px] inline-flex items-center gap-1.5">
                        <label
                            for="currency"
                            class="text-sm font-medium text-base-100"
                        >
                            Deposit
                            <span
                                v-text="
                                    depositType === 'percentage'
                                        ? 'Percentage'
                                        : 'Fixed Amount'
                                "
                            ></span>
                        </label>
                    </div>
                    <div class="flex-1">
                        <div
                            class="flex items-center bg-white gap-1.5 max-w-[320px] px-1 rounded border border-base-30"
                        >
                            <span
                                v-if="depositType === 'percentage'"
                                class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                >USD $</span
                            >
                            <Input
                                id="custom_payment_price"
                                class="w-full border-transparent h-[42px]"
                                type="text"
                            />
                            <span
                                v-if="depositType !== 'percentage'"
                                class="flex items-center text-base-100 whitespace-nowrap py-0.5 px-3 min-h-[36px] rounded-sm bg-base-20 text-[13px] font-medium"
                                >%</span
                            >
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
