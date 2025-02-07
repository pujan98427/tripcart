<script setup lang="ts">
import Accordion from "@/components/Accordion.vue";
import Button from "@/components/Button.vue";
import Input from "@/components/Input.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import ToolTip from "@/components/ToolTip.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import HelpToolSvg from "@/svgs/HelpToolSvg.vue";
import UploadSvg from "@/svgs/UploadSvg.vue";
import draggable from "vuedraggable";
import { ref, watch, onMounted } from "vue";
import Editor from "@/components/Editor.vue";
import { usePackageStore } from "@/store/usePackageStore.js";
import { useAuthStore } from "@/store/useAuthStore";
import { useTripStore } from "@/store/useTripStore.js";
import { storeToRefs } from "pinia";

const packageStore = usePackageStore();
const useAuth = useAuthStore();
const useTrip = useTripStore();
const { generalTrip } = storeToRefs(useTrip);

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

onMounted(async () => {
  await packageStore.fetchCurrency(useAuth.user.currency);
  await packageStore.fetchFeatures();
  await packageStore.fetchDepositAmount(generalTrip.value.slug);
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

                        <div
                            v-if="
                                currentPackageCategory.key == 'adult' ||
                                currentPackageCategory.key == 'child'
                            "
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
                                        v-model="packageStore.groupSizeDiscountEnabled"
                                    />
                                </div>
                            </div>

                            <div
                                class="bg-base-20 p-6 mt-6 rounded-lg"
                                v-if="packageStore.groupSizeDiscountEnabled"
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

                        <!-- details -->
                        <div
                            class="space-y-5 mt-5"
                            v-if="currentPackageCategory.key == 'details'"
                        >
                            <div
                                class="flex flex-col tablet-md:flex-row gap:4 md:gap-10"
                            >
                                <div class="max-w-[320px]">
                                    <div
                                        class="basis-[165px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            class="text-sm font-semibold text-base-100"
                                            for="email_address"
                                        >
                                            Add Gallery</label
                                        >
                                    </div>
                                    <div class="mt-4">
                                        <div
                                            class="rounded-xl p-4 cursor-pointer text-center border border-base-30 w-full"
                                        >
                                            <span
                                                class="inline-block text-center text-primary-100"
                                            >
                                                <UploadSvg />
                                            </span>
                                            <p
                                                class="text-sm leading-[2] text-base-50"
                                            >
                                                <span
                                                    class="font-semibold text-primary-100"
                                                    >Click to upload</span
                                                >
                                                or drag and drop PNG or JPG
                                                (max. 800x400px)
                                            </p>
                                        </div>
                                    </div>
                                    <!-- <div
                                       
                                    >
                                        <draggable
                                          
                                            item-key="id"
                                            handle=".handle"
                                            name="flip-list"
                                            class="grid grid-cols-2 tablet-md:grid-cols-3 mt-4 gap-4"
                                            :animation="200"
                                            tag="ul"
                                            @end="drag = false"
                                            @start="drag = true"
                                        >
                                            <template
                                                #item="{
                                                    element: selectedImage,
                                                    index,
                                                }"
                                            >
                                                <transition-group
                                                    tag="li"
                                                    class="mx-auto group w-full h-[70px] relative"
                                                    name="slide-up"
                                                    :animation="200"
                                                    :key="index"
                                                >
                                                    <img
                                                        :alt="
                                                            selectedImage.alt_text
                                                        "
                                                        v-lazy="{
                                                            src: selectedImage.thumbnail,
                                                        }"
                                                        class="rounded-lg w-full h-full object-cover"
                                                    />
                                                    <button
                                                        class="bg-white absolute group-hover:opacity-100 opacity-0 top-2/4 left-2/4 -translate-x-2/4 -translate-y-2/4 w-8 h-8 rounded-full flex items-center justify-center text-base-50 hover:text-alert-red"
                                                        type="button"
                                                        @click="
                                                            () =>
                                                                removeSelectedImage(
                                                                    index,
                                                                )
                                                        "
                                                    >
                                                        <DeleteSvg />
                                                    </button>
                                                    <span
                                                        class="text-base-50 handle hover:text-primary-100 absolute left-0 top-2/4 shadow-2 -translate-x-2/4 -translate-y-2/4 bg-white rounded cursor-move"
                                                    >
                                                        <DragSvg />
                                                    </span>
                                                </transition-group>
                                            </template>
                                        </draggable>
                                    </div> -->
                                </div>
                                <div class="flex-1">
                                    <div
                                        class="basis-[280px] inline-flex items-center gap-1.5"
                                    >
                                        <label
                                            class="text-sm font-medium text-base-100"
                                            for="package_type"
                                            >Package Highlights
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
                                                unavailable for
                                                booking.</ToolTip
                                            >
                                        </span>
                                    </div>
                                    <div
                                        class="mt-4 border-t border-base-20 pt-2"
                                    >
                                        <Editor />
                                    </div>
                                </div>
                            </div>
                            <div class="flex-1">
                                <div
                                    class="basis-[280px] inline-flex items-center gap-1.5"
                                >
                                    <label
                                        class="text-sm font-medium text-base-100"
                                        for="package_type"
                                        >Description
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
                                <div class="mt-4 border-t border-base-20 pt-2">
                                    <Editor />
                                </div>
                            </div>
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
      
    </div>
</template>
