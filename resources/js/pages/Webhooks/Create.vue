<script setup lang="ts">
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AsideMenu from "@/layouts/aside/AsideMenu.vue";
import Input from "@/components/Input.vue";
import Button from "@/components/Button.vue";
import CheckBox from "@/components/CheckBox.vue";
import SwitchToggle from "@/components/SwitchToggle.vue";
import { ref } from "vue";

const loading = ref(false);
</script>
<template>
    <Layout>
        <Header />
        <AsideMenu />
        <main class="bg-white min-h-full">
            <section class="pl-[282px] pb-8">
              
                <div class="">
                    <div class="max-w-[1139px] pt-8 px-8 bg-white mx-auto">
                        <h2 class="text-3xl text-base-90">New Webhook</h2>

                    </div>
                   
                    <div class="border-t border-base-30 my-6"></div>
                </div>
                <div class="max-w-[1139px] mx-auto px-8">
                    <form class="space-y-6" >
                        <div
                            class="flex flex-col tablet-md:items-center tablet-md:flex-row gap-4"
                        >
                            <div class="tablet-md:basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="consent_message"
                                >
                                   Endpoint URL
                                </label>
                            </div>
                            <div class="flex-1">
                                <Input
                                    type="text"
                                    placeholder="Enter endpoint url"
                                />
                            </div>
                        </div>
                        <div
                            class="flex flex-col tablet-md:items-start tablet-md:flex-row gap-4"
                        >
                            <div class="tablet-md:basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="email_address"
                                >
                                  Choose events to send
                                </label>
                            </div>
                            <div class="flex-1 border-base-30 border rounded-lg p-4 max-h-[370px] overflow-y-auto">
                              <ul class="space-y-2">
                                <li v-for="i in 10" :key="i">
                                    <CheckBox label="New Booking" />
                                </li>
                              </ul>
                            </div>
                        </div>
                        <div
                            class="flex flex-col tablet-md:items-center tablet-md:flex-row gap-4"
                        >
                            <div class="tablet-md:basis-[248px]">
                                <label
                                    class="text-sm font-semibold text-base-100 block"
                                    for="consent_message"
                                >
                                  Active
                                </label>
                            </div>
                            <div class="flex-1">
                               <SwitchToggle />
                            </div>
                        </div>
                        <div class="border-t border-base-20"></div>
                        <div class="space-x-4">
                            <Button
                                type="submit"
                                :loading="loading"
                                classes="py-[11px] px-6 "
                            >
                               Create Webhook
                            </Button>
                            <Button
                                classes="py-[11px] px-6 "
                            >
                               Cancel
                            </Button>

                        </div>
                    </form>
                </div>
            </section>
        </main>
    </Layout>
</template>
