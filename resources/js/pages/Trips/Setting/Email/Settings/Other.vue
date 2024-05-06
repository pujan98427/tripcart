<script setup lang="ts">
import Button from "@/components/Button.vue";
import ButtonOutline from "@/components/ButtonOutline.vue";
import Input from "@/components/Input.vue";
import EyeOffSvg from '@/svgs/EyeOffSvg.vue';
import EyeSvg from '@/svgs/EyeSvg.vue';
import { ref } from "vue";
let passwordTypePassword = ref(true, true);
</script>
<template>
    <div class="mt-6">
        <div class="space-y-6">
            <div class="flex items-center flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                    SMTP Host
                    </label>
                </div>
                <div class="flex-1">
                    <div class="">
                        <Input
                            class="w-full"
                            placeholder=""
                            type="url"
                        />
                    </div>
                  
                    <ValidationError />
                </div>
            </div>
            <div class="flex items-center flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                    SMTP Port
                    </label>
                </div>
                <div class="flex-1">
                    <div class="">
                        <Input
                            class="w-full"
                            placeholder=""
                            type="url"
                        />
                    </div>
                  
                    <ValidationError />
                </div>
            </div>
            <div class="flex items-center flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                    SMTP Username
                    </label>
                </div>
                <div class="flex-1">
                    <div class="">
                        <Input
                            class="w-full"
                            placeholder=""
                            type="url"
                        />
                    </div>
                  
                    <ValidationError />
                </div>
            </div>
            <div class="flex items-center flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                    SMTP Password
                    </label>
                </div>
                <div class="flex-1">
                    <div class="relative">
                        <Input
                            class="w-full"
                            placeholder="***********"
                            :type="passwordTypePassword ? 'password' : 'text'"
                        />
                        <span
                        v-if="!passwordTypePassword"
                                    class="pw-icon absolute text-base-50 right-4 bottom-4 cursor-pointer"
                                    @click="passwordTypePassword = !passwordTypePassword"
                                >
                                    <EyeSvg class="stroke-base-50 w-5" />
                                </span>
                                <span
                                v-else
                                    class="pw-icon absolute text-base-50 right-4 bottom-3 cursor-pointer"
                                    @click="passwordTypePassword = !passwordTypePassword"
                                >
                                    <EyeOffSvg class="stroke-base-50 w-5" />
                                </span>
                    </div>
                 
                    <ValidationError />
                </div>
            </div>
            <div class="border-t border-base-30"></div>
            <h3 class="text-xl">Sender Details</h3>
            <div class="flex flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                        From Name
                    </label>
                </div>
                <div class="flex-1">
                    <Input
                        class="w-full"
                        placeholder="Name here..."
                        type="url"
                    />

                    <ValidationError />
                </div>
            </div>
            <div class="flex items-start flex-col tablet-md:flex-row gap-4">
                <div class="basis-[200px] inline-flex items-center gap-1.5">
                    <label
                        class="text-sm font-semibold text-base-100"
                        for="email_address"
                    >
                        From Email
                    </label>
                </div>
                <div class="flex-1">
                    <Input
                        class="w-full"
                        placeholder="user@travelsaas.com"
                        type="url"
                    />
                    <p class="text-xs text-base-70 mt-1 leading-[1.7]">
                        You should use your domain email address. Avoid using Gmail, Yahoo, etc., to avoid landing your emails in spam.
                    </p>

                    <ValidationError />
                </div>
            </div>
        </div>
        <div class="border-t border-base-30 my-8"></div>
        <div class="flex gap-4">
            <ButtonOutline class="py-2.5 px-6 text-sm"> Test Connection </ButtonOutline>
            <Button classes="py-2.5 px-6 text-sm" type="submit"> Save Settings </Button>

        </div>
    </div>
</template>

<style scoped></style>
 