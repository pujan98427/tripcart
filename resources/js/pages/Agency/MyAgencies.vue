<script setup lang="ts">
import Button from "@/components/Button.vue";
import Header from "@/components/Header.vue";
import Layout from "@/layouts/Layout.vue";
import AddSvg from "@/svgs/AddSvg.vue";
import SearchField from "@/components/SearchField.vue";
</script>

<template>
    <Layout>
        <Header />
        <main class="">
           
            <section class="">
                <div class="max-w-[1200px] p-8 bg-white mx-auto">
                    <div>
                        <div class="flex items-center justify-between">
                            <h2 class="text-3xl">Your Agencies</h2>
                            <div class="flex justify-center items-center gap-3">
                                <SearchField class="max-w-[320px]" />
                                <Button
                                    classes="py-[11px] gap-2 inline-flex  px-6  text-sm"
                                >
                                    <span class="inline-flex">
                                        <AddSvg />
                                    </span>
                                    Add Agency
                                </Button>
                            </div>
                        </div>
                        <div class="mt-6 space-y-4">
                            <div
                                class="flex items-center px-4 py-3 border border-base-20 rounded-xl"
                                v-for="i in 3"
                            >
                                <div class="flex gap-4 items-center flex-1">
                                    <figure>
                                        <img
                                            :src="`https://ui-avatars.com/api/?name=Wanderlust+Adventure&amp;size=48&amp;rounded=true&amp;background=EEF4F9&amp;color=111322`"
                                            alt=""
                                            class="rounded-lg"
                                        />
                                    </figure>
                                    <div class="">
                                        <h3 class="text-lg leading-[28px]">
                                            Wanderlust Adventure Co.
                                        </h3>
                                        <p class="mt-1 text-base-50 text-sm leading-[20px]">
                                            wanderlust-adventure.ontripcart.com
                                        </p>
                                    </div>
                                </div>
                                <div
                                    class="inline-flex gap-4 items-center mt-4"
                                >
                                    <Button :outline="true">
                                        Visit Website
                                    </Button>
                                    <Button :outline="true">
                                        Open Dashboard
                                    </Button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </Layout>
</template>
