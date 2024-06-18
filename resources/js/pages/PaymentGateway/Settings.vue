<script lang="ts" setup>
import Button from "@/components/Button.vue";
import CheckBox from "@/components/CheckBox.vue";
import Input from "@/components/Input.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import DragSvg from "@/svgs/DragSvg.vue";
import { ref } from "vue";
import VSelect from "vue-select";
import "vue-select/dist/vue-select.css";
const selectedGateway = ref<string>("stripe");
const gatewayList = [
    {
        id: 1,
        name: "Stripe",
        value: "stripe",
    },
    {
        id: 2,
        name: "Paypal",
        value: "paypal",
    },
    {
        id: 3,
        name: "Razorpay",
        value: "razorpay",
    },
];
</script>

<template>
    <div class="mt-8 space-y-6">
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[248px] gap-1.5">
                <label class="text-sm font-semibold text-base-100">
                    Default Gateway</label
                >
            </div>
            <div class="flex-1">
                <v-select
                    v-model="selectedGateway"
                    :options="gatewayList"
                    label="name"
                    class="max-w-[234px]"
                    track-by="id"
                    :clearable="false"
                    :searchable="false"
                />
                <p class="mt-4 text-base-70 text-sm">
                    Choose the gateway your checkout will use by default. <br />
                    If you choose Automatic, the first enabled gateway from the
                    Active Gateways will be used.
                </p>
            </div>
        </div>
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[248px] = gap-1.5">
                <label class="text-sm font-semibold text-base-100">
                    Payment Method Icons</label
                >
            </div>
            <div class="flex-1">
                <div class="max-w-[356px] w-full space-y-4">
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center gap-3">
                            <CheckBox />
                            <img src="/images/payment/mastercard.png" alt="" />
                            <span class="font-medium">Mastercard</span>
                        </div>
                        <DragSvg />
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center gap-3">
                            <CheckBox />
                            <img src="/images/payment/visa.png" alt="" />
                            <span class="font-medium">Visa</span>
                        </div>
                        <DragSvg />
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center gap-3">
                            <CheckBox />
                            <img
                                src="/images/payment/americanExpress.png"
                                alt=""
                            />
                            <span class="font-medium">americanExpress</span>
                        </div>
                        <DragSvg />
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center gap-3">
                            <CheckBox />
                            <img src="/images/payment/Discover.png" alt="" />
                            <span class="font-medium">Discover</span>
                        </div>
                        <DragSvg />
                    </div>
                    <div class="flex items-center justify-between">
                        <div class="inline-flex items-center gap-3">
                            <CheckBox />
                            <img src="/images/payment/paypal2.png" alt="" />
                            <span class="font-medium">Paypal</span>
                        </div>
                        <DragSvg />
                    </div>
                </div>
            </div>
        </div>
        <div class="flex flex-col tablet-md:flex-row gap-4">
            <div class="basis-[248px] gap-1.5">
                <label class="text-sm font-semibold text-base-100">
                    Privacy Consent</label
                >
            </div>
            <div class="flex-1 ">
                <div class="flex gap-2">
                    <Input type="text" class="flex-1 !h-12" placeholder="I agree to" />
                    
                    <v-select
                        v-model="selectedGateway"
                        :options="gatewayList"
                        label="name"
                        class="flex-1 w-full"
                        track-by="id"
                        :clearable="false"
                        :searchable="false"
                    />

                </div>
            </div>
        </div>
        <div class="border-t border-base-20 pt-2"></div>
        <Button class="pt-2">Save</Button>
        
    </div>
</template>
